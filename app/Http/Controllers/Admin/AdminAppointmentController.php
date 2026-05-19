<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\PortalNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $this->deleteMissedAppointments();

        $query = Appointment::query()->with('assignedStaff')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('doctor', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('clinic_location', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('doctor')) {
            $query->where('doctor', $request->doctor);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $appointments = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'approved' => Appointment::where('status', 'approved')->count(),
            'declined' => Appointment::where('status', 'declined')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
        ];

        $doctors = Appointment::query()
            ->whereNotNull('doctor')
            ->where('doctor', '!=', '')
            ->distinct()
            ->orderBy('doctor')
            ->pluck('doctor')
            ->merge($this->knownDoctors())
            ->unique()
            ->values();

        $staffMembers = User::where('is_admin', true)->orderBy('name')->get(['id', 'name', 'email']);

        $calendarMonth = $this->calendarMonth($request);
        $calendarStart = $calendarMonth->copy()->startOfMonth()->startOfWeek();
        $calendarEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek();

        $calendarQuery = Appointment::query()
            ->whereBetween('date', [
                $calendarStart->toDateString(),
                $calendarEnd->toDateString(),
            ])
            ->orderBy('date')
            ->orderBy('time');

        if ($request->filled('status')) {
            $calendarQuery->where('status', $request->status);
        }

        if ($request->filled('doctor')) {
            $calendarQuery->where('doctor', $request->doctor);
        }

        $calendarAppointments = $calendarQuery->get()->groupBy(fn ($appointment) => $appointment->date->toDateString());

        $calendarWeeks = collect();
        $cursor = $calendarStart->copy();
        while ($cursor <= $calendarEnd) {
            $week = collect();
            for ($day = 0; $day < 7; $day++) {
                $dateKey = $cursor->toDateString();
                $week->push([
                    'date' => $cursor->copy(),
                    'appointments' => $calendarAppointments->get($dateKey, collect()),
                ]);
                $cursor->addDay();
            }
            $calendarWeeks->push($week);
        }

        $calendarCounts = [
            'pending' => $calendarAppointments->flatten(1)->where('status', 'pending')->count(),
            'approved' => $calendarAppointments->flatten(1)->where('status', 'approved')->count(),
            'declined' => $calendarAppointments->flatten(1)->where('status', 'declined')->count(),
            'completed' => $calendarAppointments->flatten(1)->where('status', 'completed')->count(),
        ];

        return view('admin.appointments.index', compact(
            'appointments',
            'stats',
            'doctors',
            'calendarMonth',
            'calendarWeeks',
            'calendarCounts',
            'staffMembers'
        ));
    }

    public function updateAssignment(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'doctor' => ['nullable', 'string', 'max:255'],
        ]);

        $staff = null;
        if (! empty($data['assigned_staff_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['assigned_staff_id']);
        }

        $oldDoctor = $appointment->doctor;
        $newDoctor = $this->emptyToNull($data['doctor'] ?? null) ?? $staff?->name ?? $appointment->doctor;

        if ($this->slotIsFull($appointment->date->toDateString(), $appointment->time, $appointment->id)) {
            return back()->withErrors([
                'time' => 'This appointment time already has 2 active bookings.',
            ]);
        }

        if ($newDoctor && $this->doctorHasActiveSlot($newDoctor, $appointment->date->toDateString(), $appointment->time, $appointment->id)) {
            return back()->withErrors([
                'doctor' => 'This doctor is already booked for the selected date and time.',
            ]);
        }

        $appointment->update([
            'assigned_staff_id' => $staff?->id,
            'doctor' => $newDoctor,
        ]);

        // Notify user and admin if the assigned doctor changed
        if ($oldDoctor !== $appointment->doctor) {
            PortalNotification::create([
                'audience' => 'user',
                'user_id' => $appointment->user_id,
                'type' => 'info',
                'title' => 'Appointment doctor updated',
                'body' => 'Your appointment doctor was changed to ' . ($appointment->doctor ?? 'Unassigned') . '.',
                'action_url' => route('appointments.index'),
            ]);

            $adminName = Auth::guard('admin')->user()->name ?? 'Admin';
            PortalNotification::create([
                'audience' => 'admin',
                'type' => 'info',
                'title' => 'Appointment doctor updated',
                'body' => $adminName . ' changed the assigned doctor for an appointment.',
                'action_url' => route('admin.appointments.index'),
            ]);
        }

        return back()->with('status', 'Appointment assignment updated successfully.');
    }

    private function emptyToNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function calendarMonth(Request $request): Carbon
    {
        try {
            return $request->filled('month')
                ? Carbon::createFromFormat('Y-m', $request->month)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            return now()->startOfMonth();
        }
    }

    private function knownDoctors(): array
    {
        return [
            'Dr. Jhon Christoper Potestas',
            'Dr. Ker Jubahib',
            'Dr. Van April Constantino',
        ];
    }

    private function doctorHasActiveSlot(string $doctor, string $date, string $time, ?int $ignoreAppointmentId = null): bool
    {
        if ($doctor === 'Any available doctor') {
            return false;
        }

        return Appointment::query()
            ->when($ignoreAppointmentId, fn ($query) => $query->whereKeyNot($ignoreAppointmentId))
            ->where('doctor', $doctor)
            ->whereDate('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    private function slotIsFull(string $date, string $time, ?int $ignoreAppointmentId = null): bool
    {
        return Appointment::query()
            ->when($ignoreAppointmentId, fn ($query) => $query->whereKeyNot($ignoreAppointmentId))
            ->whereDate('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'approved'])
            ->count() >= 2;
    }

    private function deleteMissedAppointments(): void
    {
        Appointment::query()
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('date', '<', now()->toDateString())
            ->delete();
    }

    public function show($id)
    {
        $appointment = Appointment::findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function approve($id)
    {
        $appointment = Appointment::findOrFail($id);
        if ($this->slotIsFull($appointment->date->toDateString(), $appointment->time, $appointment->id)) {
            $message = 'This appointment time already has 2 active bookings.';

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors(['time' => $message]);
        }

        if ($this->doctorHasActiveSlot($appointment->doctor, $appointment->date->toDateString(), $appointment->time, $appointment->id)) {
            $message = 'This doctor is already booked for the selected date and time.';

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors(['doctor' => $message]);
        }

        $appointment->status = 'approved';
        $appointment->admin_note = 'Your appointment has been approved.';
        $appointment->save();

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $appointment->user_id,
            'type' => 'success',
            'title' => 'Appointment approved',
            'body' => 'Your appointment was approved. Date: ' . ($appointment->date ?? '') . ' Time: ' . ($appointment->time ?? '') . '.',
            'action_url' => route('appointments.index'),
        ]);

        $adminName = Auth::guard('admin')->user()->name ?? 'Admin';
        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'success',
            'title' => 'Appointment approved',
            'body' => $adminName . ' approved an appointment request.',
            'action_url' => route('admin.appointments.index'),
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Appointment approved successfully.',
                'status' => 'approved'
            ]);
        }

        return back()->with('status', 'Appointment approved successfully.');
    }

    public function decline($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'declined';
        $appointment->admin_note = 'Your appointment has been declined.';
        $appointment->save();

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $appointment->user_id,
            'type' => 'danger',
            'title' => 'Appointment declined',
            'body' => 'Your appointment was declined. Please submit another request if needed.',
            'action_url' => route('appointments.index'),
        ]);

        $adminName = Auth::guard('admin')->user()->name ?? 'Admin';
        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'warning',
            'title' => 'Appointment declined',
            'body' => $adminName . ' declined an appointment request.',
            'action_url' => route('admin.appointments.index'),
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Appointment declined successfully.',
                'status' => 'declined'
            ]);
        }

        return back()->with('status', 'Appointment declined successfully.');
    }

    public function complete($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->status = 'completed';
        $appointment->admin_note = 'Your appointment has been marked as completed.';
        $appointment->save();

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $appointment->user_id,
            'type' => 'success',
            'title' => 'Appointment completed',
            'body' => 'Your appointment was marked as completed. Thank you!',
            'action_url' => route('appointments.index'),
        ]);

        $adminName = Auth::guard('admin')->user()->name ?? 'Admin';
        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'success',
            'title' => 'Appointment completed',
            'body' => $adminName . ' marked an appointment as completed.',
            'action_url' => route('admin.appointments.index'),
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Appointment completed successfully.',
                'status' => 'completed'
            ]);
        }

        return back()->with('status', 'Appointment completed successfully.');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Appointment deleted successfully.'
            ]);
        }

        return back()->with('status', 'Appointment deleted successfully.');
    }
}
