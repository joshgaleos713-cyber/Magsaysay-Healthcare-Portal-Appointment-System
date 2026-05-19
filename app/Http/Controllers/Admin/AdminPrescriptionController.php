<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalNotification;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminPrescriptionController extends Controller
{
    private const STATUSES = ['Active', 'Expiring Soon', 'Completed'];

    public function index(Request $request)
    {
        $query = Prescription::query()->with(['user', 'assignedStaff'])->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('medications', 'like', "%{$search}%")
                    ->orWhere('doctor', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('refill_status')) {
            $query->where('refill_status', $request->refill_status);
        }

        if ($request->filled('staff_id')) {
            $query->where('assigned_staff_id', $request->integer('staff_id'));
        }

        $prescriptions = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Prescription::count(),
            'pending_refills' => Prescription::where('refill_status', 'Pending')->count(),
            'active' => Prescription::where('status', 'Active')->count(),
            'expiring_soon' => Prescription::where('status', 'Expiring Soon')->count(),
        ];

        $patients = User::query()
            ->where('is_admin', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $staffMembers = User::query()
            ->where('is_admin', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.prescriptions.index', compact('prescriptions', 'stats', 'patients', 'staffMembers'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedPrescriptionData($request);
        $data['refill_status'] = 'None';

        $prescription = Prescription::create($data);

        $this->notifyUser(
            $prescription->user_id,
            'success',
            'New prescription issued',
            'A prescription for '.$prescription->name.' was added to your account.'
        );

        return back()->with('status', 'Prescription issued to patient successfully.');
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'exists:users,id'],
            'bulk_name' => ['required', 'string', 'max:255'],
            'bulk_dosage' => ['nullable', 'string', 'max:255'],
            'bulk_frequency' => ['nullable', 'string', 'max:255'],
            'bulk_quantity' => ['nullable', 'string', 'max:255'],
            'bulk_start_date' => ['nullable', 'date'],
            'bulk_end_date' => ['nullable', 'date', 'after_or_equal:bulk_start_date'],
            'bulk_instructions' => ['nullable', 'string', 'max:2000'],
            'bulk_pharmacy_notes' => ['nullable', 'string', 'max:2000'],
            'bulk_status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'bulk_refill_count' => ['nullable', 'integer', 'min:0', 'max:24'],
            'bulk_refill_available' => ['nullable', 'boolean'],
            'bulk_assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'bulk_doctor' => ['nullable', 'string', 'max:255'],
        ]);

        $patients = User::query()
            ->whereIn('id', $data['user_ids'])
            ->where('is_admin', false)
            ->get();

        if ($patients->isEmpty()) {
            throw ValidationException::withMessages([
                'user_ids' => 'Choose at least one patient account.',
            ]);
        }

        $staff = null;
        if (! empty($data['bulk_assigned_staff_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['bulk_assigned_staff_id']);
        }

        $refillCount = (int) ($data['bulk_refill_count'] ?? 0);
        $refillAvailable = $request->boolean('bulk_refill_available');

        if ($refillAvailable && $refillCount < 1) {
            throw ValidationException::withMessages([
                'bulk_refill_count' => 'Set at least one refill before marking these prescriptions refillable.',
            ]);
        }

        if ($refillAvailable && $data['bulk_status'] === 'Completed') {
            throw ValidationException::withMessages([
                'bulk_refill_available' => 'Completed prescriptions cannot be marked refillable.',
            ]);
        }

        foreach ($patients as $patient) {
            $prescription = Prescription::create([
                'user_id' => $patient->id,
                'email' => $patient->email,
                'name' => trim($data['bulk_name']),
                'dosage' => $this->emptyToNull($data['bulk_dosage'] ?? null),
                'frequency' => $this->emptyToNull($data['bulk_frequency'] ?? null),
                'quantity' => $this->emptyToNull($data['bulk_quantity'] ?? null),
                'start_date' => $data['bulk_start_date'] ?? null,
                'end_date' => $data['bulk_end_date'] ?? null,
                'instructions' => $this->emptyToNull($data['bulk_instructions'] ?? null),
                'pharmacy_notes' => $this->emptyToNull($data['bulk_pharmacy_notes'] ?? null),
                'status' => $data['bulk_status'],
                'refill_count' => $refillCount,
                'refill_available' => $refillAvailable,
                'refill_status' => 'None',
                'assigned_staff_id' => $staff?->id,
                'doctor' => $this->emptyToNull($data['bulk_doctor'] ?? null) ?? $staff?->name,
            ]);

            $this->notifyUser(
                $prescription->user_id,
                'success',
                'New prescription issued',
                'A prescription for '.$prescription->name.' was added to your account.'
            );
        }

        return back()->with('status', 'Bulk prescriptions issued to '.$patients->count().' patient(s).');
    }

    public function update(Request $request, Prescription $prescription)
    {
        $data = $this->validatedPrescriptionData($request);

        $prescription->fill($data);

        if ($prescription->status === 'Completed') {
            $prescription->refill_status = 'None';
            $prescription->refill_available = false;
        }

        if ((int) $prescription->refill_count <= 0) {
            $prescription->refill_available = false;

            if (($prescription->refill_status ?? 'None') === 'Pending') {
                $prescription->refill_status = 'None';
            }
        }

        $prescription->save();

        $this->notifyUser(
            $prescription->user_id,
            'info',
            'Prescription updated',
            'Your prescription for '.$prescription->name.' was updated.'
        );

        return back()->with('status', 'Prescription updated successfully.');
    }

    public function destroy(Prescription $prescription)
    {
        $userId = $prescription->user_id;
        $name = $prescription->name ?? 'a prescription';

        $prescription->delete();

        $this->notifyUser(
            $userId,
            'warning',
            'Prescription removed',
            'Your prescription for '.$name.' was removed from your account.'
        );

        return back()->with('status', 'Prescription deleted successfully.');
    }

    public function updateAssignment(Request $request, Prescription $prescription)
    {
        $data = $request->validate([
            'assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'doctor' => ['nullable', 'string', 'max:255'],
        ]);

        $staff = null;
        if (! empty($data['assigned_staff_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['assigned_staff_id']);
        }

        $prescription->update([
            'assigned_staff_id' => $staff?->id,
            'doctor' => $this->emptyToNull($data['doctor'] ?? null) ?? $staff?->name ?? $prescription->doctor,
        ]);

        return back()->with('status', 'Prescription assignment updated successfully.');
    }

    public function approveRefill(Prescription $prescription)
    {
        if (($prescription->refill_status ?? 'None') !== 'Pending') {
            return back()->with('status', 'Only pending refill requests can be approved.');
        }

        if (($prescription->status ?? 'Active') === 'Completed') {
            return back()->with('status', 'Completed prescriptions cannot be refilled.');
        }

        if ((int) $prescription->refill_count <= 0) {
            $prescription->refill_available = false;
            $prescription->refill_status = 'None';
            $prescription->save();

            return back()->with('status', 'No refills are left for this prescription.');
        }

        $prescription->refill_status = 'Approved';
        $prescription->refill_count = (int) $prescription->refill_count - 1;
        $prescription->refill_available = (int) $prescription->refill_count > 0;
        $prescription->last_refilled_at = now();
        $prescription->save();

        $this->notifyUser(
            $prescription->user_id,
            'success',
            'Refill approved',
            'Your refill request for '.($prescription->name ?? 'your prescription').' was approved.'
        );

        return back()->with('status', 'Refill request approved.');
    }

    public function declineRefill(Prescription $prescription)
    {
        if (($prescription->refill_status ?? 'None') !== 'Pending') {
            return back()->with('status', 'Only pending refill requests can be declined.');
        }

        $prescription->refill_status = 'Declined';
        $prescription->refill_available = false;
        $prescription->save();

        $this->notifyUser(
            $prescription->user_id,
            'danger',
            'Refill declined',
            'Your refill request for '.($prescription->name ?? 'your prescription').' was declined.'
        );

        return back()->with('status', 'Refill request declined.');
    }

    public function toggleRefillAvailable(Prescription $prescription)
    {
        if (($prescription->status ?? 'Active') === 'Completed') {
            return back()->with('status', 'Completed prescriptions cannot be marked refillable.');
        }

        $prescription->refill_available = ! (bool) $prescription->refill_available;

        if ($prescription->refill_available && (int) $prescription->refill_count <= 0) {
            $prescription->refill_count = 1;
        }

        $prescription->save();

        $this->notifyUser(
            $prescription->user_id,
            'info',
            'Refill availability updated',
            'Refill availability for '.($prescription->name ?? 'your prescription').' is now '.($prescription->refill_available ? 'available.' : 'unavailable.')
        );

        return back()->with('status', 'Refill availability updated.');
    }

    public function bulkAction(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:prescriptions,id'],
            'action' => ['required', 'string', 'in:delete,approve_refill'],
        ]);

        $prescriptions = Prescription::whereIn('id', $data['ids'])->get();

        if ($data['action'] === 'delete') {
            foreach ($prescriptions as $p) {
                $userId = $p->user_id;
                $name = $p->name ?? 'a prescription';
                $p->delete();

                $this->notifyUser(
                    $userId,
                    'warning',
                    'Prescription removed',
                    'Your prescription for '.$name.' was removed from your account.'
                );
            }

            return back()->with('status', 'Selected prescriptions deleted.');
        }

        if ($data['action'] === 'approve_refill') {
            foreach ($prescriptions as $p) {
                if (($p->refill_status ?? 'None') !== 'Pending') {
                    continue;
                }

                if (($p->status ?? 'Active') === 'Completed') {
                    continue;
                }

                if ((int) $p->refill_count <= 0) {
                    $p->refill_available = false;
                    $p->refill_status = 'None';
                    $p->save();
                    continue;
                }

                $p->refill_status = 'Approved';
                $p->refill_count = (int) $p->refill_count - 1;
                $p->refill_available = (int) $p->refill_count > 0;
                $p->last_refilled_at = now();
                $p->save();

                $this->notifyUser(
                    $p->user_id,
                    'success',
                    'Refill approved',
                    'Your refill request for '.($p->name ?? 'your prescription').' was approved.'
                );
            }

            return back()->with('status', 'Selected refill requests processed.');
        }

        return back()->with('status', 'No action taken.');
    }

    public function exportCsv(Request $request)
    {
        $query = Prescription::query()->with(['user', 'assignedStaff'])->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('medications', 'like', "%{$search}%")
                    ->orWhere('doctor', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('refill_status')) {
            $query->where('refill_status', $request->refill_status);
        }

        if ($request->filled('staff_id')) {
            $query->where('assigned_staff_id', $request->integer('staff_id'));
        }

        $prescriptions = $query->get();

        $columns = [
            'Patient Name', 'Patient Email', 'Medication', 'Doctor', 'Dosage', 'Frequency', 'Quantity', 'Start Date', 'End Date', 'Status', 'Refill Status', 'Refill Available', 'Refill Count', 'Assigned Staff', 'Taken Count', 'Last Taken', 'Last Refilled', 'Medications', 'Instructions', 'Pharmacy Notes', 'Issued At'
        ];

        $callback = function () use ($prescriptions, $columns) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, $columns);

            foreach ($prescriptions as $p) {
                fputcsv($FH, [
                    $p->user?->name ?? '',
                    $p->user?->email ?? $p->email ?? '',
                    $p->name ?? '',
                    $p->doctor ?? '',
                    $p->dosage ?? '',
                    $p->frequency ?? '',
                    $p->quantity ?? '',
                    $p->start_date?->toDateString() ?? '',
                    $p->end_date?->toDateString() ?? '',
                    $p->status ?? '',
                    $p->refill_status ?? '',
                    ($p->refill_available ?? false) ? 'Yes' : 'No',
                    (int) ($p->refill_count ?? 0),
                    $p->assignedStaff?->name ?? '',
                    (int) ($p->taken_count ?? 0),
                    $p->last_taken_at?->toDateTimeString() ?? '',
                    $p->last_refilled_at?->toDateTimeString() ?? '',
                    $p->medications ?? '',
                    $p->instructions ?? '',
                    $p->pharmacy_notes ?? '',
                    $p->created_at?->toDateTimeString() ?? '',
                ]);
            }

            fclose($FH);
        };

        $filename = 'prescriptions-'.now()->format('YmdHis').'.csv';

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    private function validatedPrescriptionData(Request $request): array
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'medications' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'refill_count' => ['nullable', 'integer', 'min:0', 'max:24'],
            'refill_available' => ['nullable', 'boolean'],
            'instructions' => ['nullable', 'string', 'max:2000'],
            'doctor' => ['nullable', 'string', 'max:255'],
            'assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'dosage' => ['nullable', 'string', 'max:255'],
            'frequency' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'pharmacy_notes' => ['nullable', 'string', 'max:2000'],
            'patient_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $patient = User::findOrFail($data['user_id']);

        if ($patient->is_admin) {
            throw ValidationException::withMessages([
                'user_id' => 'Choose a patient account, not an admin account.',
            ]);
        }

        $staff = null;
        if (! empty($data['assigned_staff_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['assigned_staff_id']);
        }

        $refillCount = (int) ($data['refill_count'] ?? 0);
        $refillAvailable = $request->boolean('refill_available');

        if ($refillAvailable && $refillCount < 1) {
            throw ValidationException::withMessages([
                'refill_count' => 'Set at least one refill before marking this prescription refillable.',
            ]);
        }

        if ($refillAvailable && $data['status'] === 'Completed') {
            throw ValidationException::withMessages([
                'refill_available' => 'Completed prescriptions cannot be marked refillable.',
            ]);
        }

        return [
            'user_id' => $patient->id,
            'name' => trim($data['name']),
            'email' => $patient->email,
            'medications' => $this->emptyToNull($data['medications'] ?? null),
            'status' => $data['status'],
            'refill_count' => $refillCount,
            'refill_available' => $refillAvailable,
            'instructions' => $this->emptyToNull($data['instructions'] ?? null),
            'doctor' => $this->emptyToNull($data['doctor'] ?? null) ?? $staff?->name,
            'assigned_staff_id' => $staff?->id,
            'dosage' => $this->emptyToNull($data['dosage'] ?? null),
            'frequency' => $this->emptyToNull($data['frequency'] ?? null),
            'quantity' => $this->emptyToNull($data['quantity'] ?? null),
            'start_date' => $data['start_date'] ?? null,
            'end_date' => $data['end_date'] ?? null,
            'pharmacy_notes' => $this->emptyToNull($data['pharmacy_notes'] ?? null),
            'patient_notes' => $this->emptyToNull($data['patient_notes'] ?? null),
        ];
    }

    private function emptyToNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function notifyUser(?int $userId, string $type, string $title, string $body): void
    {
        if (! $userId) {
            return;
        }

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'action_url' => route('prescriptions.index'),
        ]);
    }
}
