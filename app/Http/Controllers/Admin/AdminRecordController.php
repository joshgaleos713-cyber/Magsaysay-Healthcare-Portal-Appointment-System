<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalNotification;
use App\Models\Record;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = Record::with(['user', 'assignedStaff', 'reviewer']);

        // Apply filters
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($request) {
                $search = trim($request->search);

                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('record_id', 'like', '%'.$search.'%')
                    ->orWhere('id', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('facility', 'like', '%'.$search.'%')
                    ->orWhere('doctor', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('staff_id')) {
            $query->where('assigned_staff_id', $request->integer('staff_id'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(15);

        // Stats
        $stats = [
            'total' => Record::count(),
            'pending_review' => Record::where('status', 'Pending')->count(),
            'available' => Record::where('status', 'Available')->count(),
            'flagged' => Record::where('status', 'Flagged')->count(),
            'urgent' => Record::where('priority', 'Urgent')->count(),
        ];

        $patients = User::where('is_admin', false)->orderBy('name')->get();
        $staffMembers = User::where('is_admin', true)->orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.records.index', compact('records', 'stats', 'patients', 'staffMembers'));
    }

    public function updateAssignment(Request $request, Record $record)
    {
        $data = $request->validate([
            'assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'doctor' => ['nullable', 'string', 'max:255'],
        ]);

        $staff = null;
        if (! empty($data['assigned_staff_id'])) {
            $staff = User::where('is_admin', true)->findOrFail($data['assigned_staff_id']);
        }

        $record->update([
            'assigned_staff_id' => $staff?->id,
            'doctor' => $this->emptyToNull($data['doctor'] ?? null) ?? $staff?->name ?? $record->doctor,
        ]);

        return back()->with('status', 'Record assignment updated successfully.');
    }

    public function updateStatus(Request $request, Record $record)
    {
        $request->validate([
            'status' => 'required|in:Pending,Available,Flagged',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $record->status;
        $newStatus = $request->status;
        $wasAwaitingReview = str_contains(strtolower((string) $record->admin_note), 'awaiting admin review')
            || str_contains(strtolower((string) $record->admin_note), 'awaiting admin');

        $adminNote = $request->admin_note;
        if ($adminNote === null) {
            $adminNote = match ($newStatus) {
                'Available' => 'Reviewed and approved by admin. This record is now available.',
                'Flagged' => 'This record was flagged by admin and needs attention.',
                default => 'Uploaded by patient. Awaiting admin review.',
            };
        }

        $record->update([
            'status' => $newStatus,
            'admin_note' => $adminNote,
            'reviewed_at' => $newStatus === 'Pending' ? null : now(),
            'reviewed_by' => $newStatus === 'Pending' ? null : ($request->user('admin')?->id ?? $request->user()?->id),
        ]);

        // Send notification to user if status changed to Available
        if (($oldStatus !== 'Available' || $wasAwaitingReview) && $newStatus === 'Available') {
            PortalNotification::create([
                'user_id' => $record->user_id,
                'audience' => 'user',
                'type' => 'record_approved',
                'title' => 'Medical Record Approved',
                'body' => "Your medical record '{$record->title}' has been reviewed and approved. You can now access it in your records section.",
                'action_url' => route('records.index'),
            ]);
        }

        $message = 'Record status updated successfully.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $record->status
            ]);
        }

        return back()->with('status', $message);
    }

    public function updateNotes(Request $request, Record $record)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $record->update([
            'admin_note' => $request->admin_note,
        ]);

        return response()->json(['success' => true, 'message' => 'Notes updated successfully.']);
    }

    public function bulkAction(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:records,id'],
            'action' => ['required', 'string', 'in:approve,flag,pending,assign'],
            'assigned_staff_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $records = Record::whereIn('id', $data['ids'])->get();

        if ($data['action'] === 'assign') {
            if (empty($data['assigned_staff_id'])) {
                throw ValidationException::withMessages([
                    'assigned_staff_id' => 'Choose a staff member before assigning selected records.',
                ]);
            }

            $staff = User::where('is_admin', true)->findOrFail($data['assigned_staff_id']);
            foreach ($records as $record) {
                $record->update([
                    'assigned_staff_id' => $staff->id,
                    'doctor' => $staff->name,
                ]);
            }

            return back()->with('status', 'Selected records assigned successfully.');
        }

        $status = match ($data['action']) {
            'approve' => 'Available',
            'flag' => 'Flagged',
            default => 'Pending',
        };

        foreach ($records as $record) {
            $record->update([
                'status' => $status,
                'admin_note' => match ($status) {
                    'Available' => 'Reviewed and approved by admin. This record is now available.',
                    'Flagged' => 'This record was flagged by admin and needs attention.',
                    default => 'Uploaded by patient. Awaiting admin review.',
                },
                'reviewed_at' => $status === 'Pending' ? null : now(),
                'reviewed_by' => $status === 'Pending' ? null : ($request->user('admin')?->id ?? $request->user()?->id),
            ]);

            if ($status === 'Available') {
                PortalNotification::create([
                    'user_id' => $record->user_id,
                    'audience' => 'user',
                    'type' => 'record_approved',
                    'title' => 'Medical Record Approved',
                    'body' => "Your medical record '{$record->title}' has been reviewed and approved.",
                    'action_url' => route('records.index'),
                ]);
            }
        }

        return back()->with('status', 'Selected records updated successfully.');
    }

    public function exportCsv(Request $request)
    {
        $query = Record::with(['user', 'assignedStaff', 'reviewer'])->latest();

        foreach (['type', 'status', 'priority'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->{$filter});
            }
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('staff_id')) {
            $query->where('assigned_staff_id', $request->integer('staff_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%'.$search.'%')
                    ->orWhere('record_id', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('facility', 'like', '%'.$search.'%')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$search.'%')->orWhere('email', 'like', '%'.$search.'%'));
            });
        }

        $records = $query->get();
        $columns = ['Record ID', 'Title', 'Type', 'Priority', 'Status', 'Patient', 'Patient Email', 'Facility', 'Doctor', 'Assigned Staff', 'Record Date', 'Reviewed At', 'Reviewer', 'File Name', 'Description', 'Admin Note'];

        $callback = function () use ($records, $columns) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, $columns);

            foreach ($records as $record) {
                fputcsv($FH, [
                    $record->record_id,
                    $record->title,
                    $record->type,
                    $record->priority,
                    $record->status,
                    $record->user?->name,
                    $record->user?->email,
                    $record->facility,
                    $record->doctor,
                    $record->assignedStaff?->name,
                    $record->date?->toDateString(),
                    $record->reviewed_at?->toDateTimeString(),
                    $record->reviewer?->name,
                    $record->file_name,
                    $record->description,
                    $record->admin_note,
                ]);
            }

            fclose($FH);
        };

        $filename = 'medical-records-'.now()->format('YmdHis').'.csv';

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    private function emptyToNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
