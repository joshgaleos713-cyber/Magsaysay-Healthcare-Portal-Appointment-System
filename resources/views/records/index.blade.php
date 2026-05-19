@extends('layouts.user')

@section('content')
@php
    $records = $records ?? collect();
    $baseQuery = \App\Models\Record::where('user_id', auth()->id());
    $stats = [
        'total' => (clone $baseQuery)->count(),
        'pending' => (clone $baseQuery)->where('status', 'Pending')->count(),
        'available' => (clone $baseQuery)->where('status', 'Available')->count(),
        'flagged' => (clone $baseQuery)->where('status', 'Flagged')->count(),
        'urgent' => (clone $baseQuery)->where('priority', 'Urgent')->count(),
    ];
    $typeCounts = (clone $baseQuery)->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-5">
        <section class="rounded-2xl bg-green-800 px-6 py-7 text-white shadow-sm">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-green-100">Patient Portal</p>
                    <h1 class="mt-2 text-3xl font-bold">Medical Records</h1>
                    <p class="mt-2 max-w-2xl text-sm text-green-50">Upload, track, and review your health documents in one organized record panel.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Dashboard</a>
                    <a href="{{ route('appointments.index') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Appointments</a>
                    <a href="{{ route('prescriptions.index') }}" class="rounded-lg bg-white/10 px-4 py-2 text-sm font-bold text-white ring-1 ring-white/15 hover:bg-white/20">Prescriptions</a>
                </div>
            </div>
        </section>

        @if(session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Please fix the following:</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-500">Total Records</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-amber-600">Pending Review</p>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ $stats['pending'] }}</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-emerald-600">Available</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $stats['available'] }}</p>
            </div>
            <div class="rounded-xl border border-rose-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-rose-600">Needs Attention</p>
                <p class="mt-2 text-2xl font-bold text-rose-700">{{ $stats['flagged'] }}</p>
            </div>
        </section>

        <section class="grid gap-5 xl:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-8">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900">Find Records</h2>
                    <p class="text-sm text-slate-500">Search by title or record ID, then narrow by type.</p>
                </div>

                <form method="GET" action="{{ route('records.index') }}" class="grid gap-3 md:grid-cols-6 md:items-end">
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Search</label>
                        <input name="search" value="{{ request('search') }}" placeholder="Title, ID, facility" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Type</label>
                        <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                            <option value="">All Types</option>
                            @foreach(['Lab', 'Prescription', 'Consultation', 'Imaging'] as $type)
                                <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                            <option value="">All Status</option>
                            @foreach(['Pending', 'Available', 'Flagged'] as $status)
                                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button class="flex-1 rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800">Apply</button>
                        <a href="{{ route('records.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Reset</a>
                    </div>
                </form>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-4">
                <h2 class="text-lg font-bold text-slate-900">Record Types</h2>
                <div class="mt-4 space-y-2">
                    @foreach(['Lab', 'Prescription', 'Consultation', 'Imaging'] as $type)
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <span class="text-sm font-semibold text-slate-600">{{ $type }}</span>
                            <span class="rounded-full bg-white px-2 py-0.5 text-xs font-bold text-slate-700">{{ $typeCounts[$type] ?? 0 }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between rounded-lg bg-rose-50 px-3 py-2">
                        <span class="text-sm font-semibold text-rose-700">Urgent uploads</span>
                        <span class="rounded-full bg-white px-2 py-0.5 text-xs font-bold text-rose-700">{{ $stats['urgent'] }}</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Upload Record</h2>
                    <p class="text-sm text-slate-500">Send a document for admin review.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('records.upload') }}" enctype="multipart/form-data" class="grid gap-3 lg:grid-cols-12 lg:items-end">
                @csrf
                <div class="lg:col-span-4">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Title</label>
                    <input name="title" placeholder="Example: Blood Test Results" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Type</label>
                    <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="Lab">Lab</option>
                        <option value="Prescription">Prescription</option>
                        <option value="Consultation">Consultation</option>
                        <option value="Imaging">Imaging</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Record Date</label>
                    <input type="date" name="date" value="{{ now()->toDateString() }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Priority</label>
                    <select name="priority" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="Normal">Normal</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">File</label>
                    <input type="file" name="file" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-green-50 file:px-3 file:py-1 file:text-xs file:font-bold file:text-green-700">
                </div>
                <div class="lg:col-span-2">
                    <button class="w-full rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800">Upload</button>
                </div>
                <div class="lg:col-span-4">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Facility / Clinic</label>
                    <input name="facility" placeholder="Where this record came from" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>
                <div class="lg:col-span-8">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Description</label>
                    <textarea name="description" rows="2" placeholder="Short note to help admin review this record" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100"></textarea>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">My Records</h2>
                    <p class="text-sm text-slate-500">{{ $records->total() }} total record{{ $records->total() === 1 ? '' : 's' }}</p>
                </div>
            </div>

            @if($records->count())
                <div class="divide-y divide-slate-100">
                    @foreach($records as $record)
                        @php
                            $status = $record->status ?? 'Pending';
                            $needsReview = $status === 'Pending' || str_contains(strtolower((string) $record->admin_note), 'awaiting admin');
                            $displayStatus = $needsReview ? 'Pending Review' : $status;
                            $statusClass = $needsReview ? 'bg-amber-50 text-amber-700 ring-amber-200' : match($status) {
                                'Available' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'Flagged' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                default => 'bg-amber-50 text-amber-700 ring-amber-200',
                            };
                            $fileUrl = $record->file_path ? asset('storage/'.$record->file_path) : null;
                            $priorityClass = ($record->priority ?? 'Normal') === 'Urgent' ? 'bg-rose-50 text-rose-700 ring-rose-200' : 'bg-slate-50 text-slate-600 ring-slate-200';
                        @endphp

                        <article class="grid gap-4 px-4 py-4 lg:grid-cols-12 lg:items-center">
                            <div class="lg:col-span-5">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-green-50 text-sm font-bold text-green-700">REC</span>
                                    <div class="min-w-0">
                                        <h3 class="truncate font-bold text-slate-900">{{ $record->title }}</h3>
                                        <p class="mt-1 text-xs text-slate-500">{{ $record->record_id ?? ('ID '.$record->id) }} / {{ $record->type ?? 'Record' }}</p>
                                        <p class="mt-1 text-xs text-slate-400">Record date {{ optional($record->date)->format('M d, Y') ?? optional($record->created_at)->format('M d, Y') }} / uploaded {{ optional($record->created_at)->format('M d, Y') }}</p>
                                        @if($record->description)
                                            <p class="mt-2 text-sm text-slate-600">{{ $record->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-3">
                                <p class="text-xs font-bold uppercase text-slate-400">Reviewer</p>
                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ $record->doctor ?? 'Pending Admin Review' }}</p>
                                @if($record->facility)
                                    <p class="mt-1 text-xs text-slate-500">{{ $record->facility }}</p>
                                @endif
                                @if($record->reviewed_at)
                                    <p class="mt-1 text-xs text-slate-400">Reviewed {{ $record->reviewed_at->format('M d, Y') }}</p>
                                @endif
                            </div>

                            <div class="lg:col-span-2">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $statusClass }}">{{ $displayStatus }}</span>
                                <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $priorityClass }}">{{ $record->priority ?? 'Normal' }}</span>
                            </div>

                            <div class="flex gap-2 lg:col-span-2 lg:justify-end">
                                @if($fileUrl)
                                    <a href="{{ $fileUrl }}" target="_blank" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">View</a>
                                    <a href="{{ $fileUrl }}" download class="rounded-lg bg-green-700 px-3 py-2 text-xs font-bold text-white hover:bg-green-800">Download</a>
                                @else
                                    <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-500">No file</span>
                                @endif
                                <button type="button" class="record-slip-print rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50" data-slip-id="record-slip-{{ $record->id }}">Print</button>
                            </div>

                            <div id="record-slip-{{ $record->id }}" class="record-print-slip hidden lg:col-span-12">
                                <div class="mx-auto max-w-xl border border-slate-300 p-6 text-slate-900">
                                    <div class="border-b border-slate-300 pb-4 text-center">
                                        <p class="text-sm font-bold uppercase tracking-wide">Magsaysay Healthcare</p>
                                        <h2 class="mt-1 text-xl font-bold">Medical Record Slip</h2>
                                        <p class="mt-1 text-xs">{{ $record->record_id ?? ('Record #'.$record->id) }}</p>
                                    </div>
                                    <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                        <p><span class="font-bold">Patient:</span><br>{{ auth()->user()->name ?? 'Patient' }}</p>
                                        <p><span class="font-bold">Type:</span><br>{{ $record->type ?? 'Record' }}</p>
                                        <p><span class="font-bold">Title:</span><br>{{ $record->title }}</p>
                                        <p><span class="font-bold">Date:</span><br>{{ optional($record->date)->format('M d, Y') ?? optional($record->created_at)->format('M d, Y') }}</p>
                                        <p><span class="font-bold">Status:</span><br>{{ $displayStatus }}</p>
                                        <p><span class="font-bold">Reviewer:</span><br>{{ $record->doctor ?? 'Pending Admin Review' }}</p>
                                        <p class="col-span-2"><span class="font-bold">Facility:</span><br>{{ $record->facility ?? 'Not specified' }}</p>
                                        <p class="col-span-2"><span class="font-bold">Description:</span><br>{{ $record->description ?? 'No description' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($record->admin_note)
                                <div class="rounded-lg bg-amber-50 px-3 py-2 text-sm text-slate-700 ring-1 ring-amber-100 lg:col-span-12">
                                    <span class="font-bold text-amber-700">Admin note:</span> {{ $record->admin_note }}
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <div class="border-t border-slate-100 bg-slate-50 px-4 py-3">{{ $records->links() }}</div>
            @else
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-sm font-bold text-green-700">0</div>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">No records found</h3>
                    <p class="mt-1 text-sm text-slate-500">Upload a record or adjust your filters.</p>
                </div>
            @endif
        </section>
    </div>
</div>
<style>
@media print {
    body.printing-record-slip * {
        visibility: hidden !important;
    }

    body.printing-record-slip .record-print-slip,
    body.printing-record-slip .record-print-slip * {
        visibility: visible !important;
    }

    body.printing-record-slip .record-print-slip {
        display: block !important;
        position: absolute;
        inset: 0 auto auto 0;
        width: 100%;
        background: white;
        padding: 24px;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.record-slip-print').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.record-print-slip').forEach(slip => slip.classList.add('hidden'));
            const slip = document.getElementById(this.dataset.slipId);
            if (!slip) return;
            slip.classList.remove('hidden');
            document.body.classList.add('printing-record-slip');
            window.print();
            document.body.classList.remove('printing-record-slip');
            slip.classList.add('hidden');
        });
    });
});
</script>
@endsection
