@extends('layouts.admin.admin')

@section('content')
@php
    $staffMembers = $staffMembers ?? collect();
    $total = max((int) ($stats['total'] ?? 0), 1);
    $percent = fn ($value) => min(((int) $value / $total) * 100, 100);
    $reviewerOptions = [
        'Pending Admin Review',
        'Records Department',
        'Nursing Staff',
        'Dr. Jhon Christoper Potestas',
        'Dr. Ker Jubahib',
        'Dr. Van April Constantino',
    ];
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-5">
        <section class="rounded-2xl bg-green-800 px-6 py-7 text-white shadow-sm">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-green-100">Records Management</p>
                    <h1 class="mt-2 text-3xl font-bold">Medical Records</h1>
                    <p class="mt-2 max-w-2xl text-sm text-green-50">Review patient uploads, assign staff, update status, and keep clinical documents organized.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Dashboard</a>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Appointments</a>
                    <a href="{{ route('admin.notifications.index') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Notifications</a>
                </div>
            </div>
        </section>

        @if(session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('status') }}</div>
        @endif

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('admin.records.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:border-green-200">
                <p class="text-xs font-bold uppercase text-slate-500">Total Records</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-slate-100"><div class="h-1 rounded-full bg-slate-700" style="width: 100%"></div></div>
            </a>
            <a href="{{ route('admin.records.index', ['status' => 'Pending']) }}" class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm hover:border-amber-200">
                <p class="text-xs font-bold uppercase text-amber-600">Pending Review</p>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ $stats['pending_review'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-amber-100"><div class="h-1 rounded-full bg-amber-500" style="width: {{ $percent($stats['pending_review'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.records.index', ['status' => 'Available']) }}" class="rounded-xl border border-emerald-100 bg-white p-4 shadow-sm hover:border-emerald-200">
                <p class="text-xs font-bold uppercase text-emerald-600">Available</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $stats['available'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-emerald-100"><div class="h-1 rounded-full bg-emerald-500" style="width: {{ $percent($stats['available'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.records.index', ['status' => 'Flagged']) }}" class="rounded-xl border border-rose-100 bg-white p-4 shadow-sm hover:border-rose-200">
                <p class="text-xs font-bold uppercase text-rose-600">Flagged</p>
                <p class="mt-2 text-2xl font-bold text-rose-700">{{ $stats['flagged'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-rose-100"><div class="h-1 rounded-full bg-rose-500" style="width: {{ $percent($stats['flagged'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.records.index', ['priority' => 'Urgent']) }}" class="rounded-xl border border-red-100 bg-white p-4 shadow-sm hover:border-red-200">
                <p class="text-xs font-bold uppercase text-red-600">Urgent</p>
                <p class="mt-2 text-2xl font-bold text-red-700">{{ $stats['urgent'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-red-100"><div class="h-1 rounded-full bg-red-500" style="width: {{ $percent($stats['urgent'] ?? 0) }}%"></div></div>
            </a>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('admin.records.index') }}" class="grid gap-3 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-3">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Search</label>
                    <input name="search" value="{{ request('search') }}" placeholder="Title, ID, patient name, or email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="lg:col-span-3">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Patient</label>
                    <select name="user_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Patients</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ request('user_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }} - {{ $patient->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Type</label>
                    <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Types</option>
                        @foreach(['Lab', 'Prescription', 'Consultation', 'Imaging'] as $type)
                            <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Available" {{ request('status') === 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="Flagged" {{ request('status') === 'Flagged' ? 'selected' : '' }}>Flagged</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Staff</label>
                    <select name="staff_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Staff</option>
                        @foreach($staffMembers as $staff)
                            <option value="{{ $staff->id }}" {{ request('staff_id') == $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Priority</label>
                    <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All</option>
                        <option value="Normal" {{ request('priority') === 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Urgent" {{ request('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="flex gap-2 lg:col-span-2">
                    <button class="flex-1 rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800">Apply</button>
                    <a href="{{ route('admin.records.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Records Panel</h2>
                    <p class="text-sm text-slate-500">{{ $records->total() }} total record{{ $records->total() === 1 ? '' : 's' }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.records.export', request()->query()) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Export CSV</a>
                    <a href="{{ route('admin.records.index', ['status' => 'Pending']) }}" class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 hover:bg-amber-100">Pending</a>
                    <a href="{{ route('admin.records.index', ['status' => 'Available']) }}" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">Available</a>
                    <a href="{{ route('admin.records.index', ['status' => 'Flagged']) }}" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100">Flagged</a>
                </div>
            </div>

            @if($records->count())
                <form method="POST" action="{{ route('admin.records.bulk-action') }}" id="recordsBulkActionForm" class="hidden">@csrf</form>
                <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="flex items-center gap-2 text-sm font-bold text-slate-600">
                        <input type="checkbox" id="selectAllRecords" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                        Select visible records
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <select name="action" form="recordsBulkActionForm" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                            <option value="approve">Approve selected</option>
                            <option value="flag">Flag selected</option>
                            <option value="pending">Move to pending</option>
                            <option value="assign">Assign selected</option>
                        </select>
                        <select name="assigned_staff_id" form="recordsBulkActionForm" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                            <option value="">Assign staff...</option>
                            @foreach($staffMembers as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" form="recordsBulkActionForm" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-bold text-white hover:bg-slate-900" onclick="return confirm('Apply this action to selected records?');">Apply</button>
                    </div>
                </div>
                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Select</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Patient</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Record</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Assignment</th>
                                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($records as $record)
                                @php
                                    $status = $record->status ?? 'Pending';
                                    $statusClass = match($status) {
                                        'Available' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                        'Flagged' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                        default => 'bg-amber-50 text-amber-700 ring-amber-200',
                                    };
                                    $typeClass = match($record->type) {
                                        'Lab' => 'bg-green-50 text-green-700',
                                        'Prescription' => 'bg-rose-50 text-rose-700',
                                        'Consultation' => 'bg-emerald-50 text-emerald-700',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                    $fileUrl = $record->file_path ? asset('storage/'.$record->file_path) : null;
                                    $needsReview = $status === 'Pending' || str_contains(strtolower((string) $record->admin_note), 'awaiting admin');
                                @endphp
                                <tr class="align-top hover:bg-slate-50">
                                    <td class="px-4 py-4">
                                        <input type="checkbox" name="ids[]" value="{{ $record->id }}" form="recordsBulkActionForm" class="record-row-checkbox h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="font-bold text-slate-900">{{ $record->user?->name ?? 'Unknown Patient' }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $record->user?->email ?? 'No email' }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="font-bold text-slate-900">{{ $record->title }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $record->record_id ?? ('ID '.$record->id) }} / {{ optional($record->date)->format('M d, Y') ?? 'No record date' }} / Uploaded {{ optional($record->created_at)->format('M d, Y') }}</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $typeClass }}">{{ $record->type }}</span>
                                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ ($record->priority ?? 'Normal') === 'Urgent' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600' }}">{{ $record->priority ?? 'Normal' }}</span>
                                            @if($record->admin_note)
                                                <span class="max-w-72 truncate text-xs text-slate-400">{{ $record->admin_note }}</span>
                                            @endif
                                        </div>
                                        @if($record->description || $record->facility)
                                            <p class="mt-2 max-w-md text-xs text-slate-500">{{ $record->facility ? $record->facility.' / ' : '' }}{{ $record->description }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <form method="POST" action="{{ route('admin.records.assignment', $record) }}" class="grid min-w-48 gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="assigned_staff_id" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                                                <option value="">Unassigned</option>
                                                @foreach($staffMembers as $staff)
                                                    <option value="{{ $staff->id }}" {{ (int) $record->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                                                @endforeach
                                            </select>
                                            <select name="doctor" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-700">
                                                @foreach($reviewerOptions as $option)
                                                    <option value="{{ $option }}" {{ ($record->doctor ?? 'Pending Admin Review') === $option ? 'selected' : '' }}>{{ $option }}</option>
                                                @endforeach
                                                @if($record->doctor && ! in_array($record->doctor, $reviewerOptions, true))
                                                    <option value="{{ $record->doctor }}" selected>{{ $record->doctor }}</option>
                                                @endif
                                            </select>
                                            <button class="rounded-lg bg-slate-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-slate-800">Save Assignment</button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $statusClass }}">{{ $status }}</span>
                                        @if($record->reviewed_at)
                                            <p class="mt-2 text-xs text-slate-400">Reviewed {{ $record->reviewed_at->format('M d, Y') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @if($fileUrl)
                                                <a href="{{ $fileUrl }}" target="_blank" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">View File</a>
                                            @endif
                                            @if($needsReview)
                                                <form method="POST" action="{{ route('admin.records.update-status', $record) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Available"><button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">Approve</button></form>
                                                <form method="POST" action="{{ route('admin.records.update-status', $record) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Flagged"><button class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-rose-700">Flag</button></form>
                                            @elseif($status === 'Flagged')
                                                <form method="POST" action="{{ route('admin.records.update-status', $record) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Available"><button class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">Resolve</button></form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-3 p-4 lg:hidden">
                    @foreach($records as $record)
                        @php
                            $status = $record->status ?? 'Pending';
                            $statusClass = match($status) {
                                'Available' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'Flagged' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default => 'bg-amber-50 text-amber-700 ring-amber-200',
                            };
                            $fileUrl = $record->file_path ? asset('storage/'.$record->file_path) : null;
                            $needsReview = $status === 'Pending' || str_contains(strtolower((string) $record->admin_note), 'awaiting admin');
                        @endphp
                        <article class="rounded-xl border border-slate-200 p-4 shadow-sm">
                            <input type="checkbox" name="ids[]" value="{{ $record->id }}" form="recordsBulkActionForm" class="record-row-checkbox mb-3 h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $record->title }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $record->user?->name ?? 'Unknown Patient' }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $record->record_id ?? ('ID '.$record->id) }} / {{ $record->type }} / {{ $record->priority ?? 'Normal' }}</p>
                                    @if($record->description)
                                        <p class="mt-2 text-sm text-slate-600">{{ $record->description }}</p>
                                    @endif
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $statusClass }}">{{ $status }}</span>
                            </div>

                            <form method="POST" action="{{ route('admin.records.assignment', $record) }}" class="mt-4 grid gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="assigned_staff_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700">
                                    <option value="">Unassigned</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}" {{ (int) $record->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                                    @endforeach
                                </select>
                                <select name="doctor" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700">
                                    @foreach($reviewerOptions as $option)
                                        <option value="{{ $option }}" {{ ($record->doctor ?? 'Pending Admin Review') === $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                    @if($record->doctor && ! in_array($record->doctor, $reviewerOptions, true))
                                        <option value="{{ $record->doctor }}" selected>{{ $record->doctor }}</option>
                                    @endif
                                </select>
                                <button class="rounded-lg bg-slate-700 px-3 py-2 text-sm font-bold text-white">Save Assignment</button>
                            </form>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @if($fileUrl)
                                    <a href="{{ $fileUrl }}" target="_blank" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-center text-sm font-bold text-slate-700">View File</a>
                                @endif
                                @if($needsReview)
                                    <form method="POST" action="{{ route('admin.records.update-status', $record) }}" class="flex-1">@csrf @method('PATCH')<input type="hidden" name="status" value="Available"><button class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white">Approve</button></form>
                                    <form method="POST" action="{{ route('admin.records.update-status', $record) }}" class="flex-1">@csrf @method('PATCH')<input type="hidden" name="status" value="Flagged"><button class="w-full rounded-lg bg-rose-600 px-3 py-2 text-sm font-bold text-white">Flag</button></form>
                                @elseif($status === 'Flagged')
                                    <form method="POST" action="{{ route('admin.records.update-status', $record) }}" class="flex-1">@csrf @method('PATCH')<input type="hidden" name="status" value="Available"><button class="w-full rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white">Resolve</button></form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="border-t border-slate-100 bg-slate-50 px-4 py-3">{{ $records->links() }}</div>
            @else
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-sm font-bold text-green-700">0</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">No records found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try changing filters or check back for new uploads.</p>
                </div>
            @endif
        </section>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllRecords');
    const checkboxes = document.querySelectorAll('.record-row-checkbox');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        });
    }
});
</script>
@endsection
