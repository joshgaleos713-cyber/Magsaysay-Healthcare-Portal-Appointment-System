@extends('layouts.admin.admin')

@section('content')
@php
    $staffMembers = $staffMembers ?? collect();
    $totalAppointments = max((int) ($stats['total'] ?? 0), 1);
    $percent = fn ($value) => min(((int) $value / $totalAppointments) * 100, 100);

    $calendarStatusStyles = [
        'pending' => 'bg-amber-500',
        'approved' => 'bg-emerald-500',
        'completed' => 'bg-green-700',
        'declined' => 'bg-rose-500',
    ];

    $getStatusClass = fn ($status) => match(strtolower($status ?? 'pending')) {
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'declined' => 'border-rose-200 bg-rose-50 text-rose-800',
        'completed' => 'border-green-200 bg-green-50 text-green-800',
        default => 'border-amber-200 bg-amber-50 text-amber-800',
    };

    $calendarQuery = request()->except('page');
    $previousMonthUrl = route('admin.appointments.index', array_merge($calendarQuery, ['month' => $calendarMonth->copy()->subMonth()->format('Y-m')]));
    $nextMonthUrl = route('admin.appointments.index', array_merge($calendarQuery, ['month' => $calendarMonth->copy()->addMonth()->format('Y-m')]));
    $todayMonthUrl = route('admin.appointments.index', array_merge($calendarQuery, ['month' => now()->format('Y-m')]));
    $calendarAgendaDays = collect($calendarWeeks)
        ->flatMap(fn ($week) => $week)
        ->filter(fn ($day) => $day['appointments']->count() > 0)
        ->values();
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-green-700">Appointment Control</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900">Appointments Management</h1>
                    <p class="mt-1 text-sm text-slate-500">Review requests, assign staff, update schedules, and manage appointment status.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Users</a>
                    <a href="{{ route('admin.records.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Records</a>
                    @if(($stats['pending'] ?? 0) > 0)
                        <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-bold text-white hover:bg-amber-700">
                            Review {{ $stats['pending'] }} Pending
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
            <a href="{{ route('admin.appointments.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:border-green-200">
                <p class="text-xs font-bold uppercase text-slate-500">Total</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stats['total'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-slate-100"><div class="h-1 rounded-full bg-slate-700" style="width: 100%"></div></div>
            </a>
            <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="rounded-xl border border-amber-100 bg-white p-4 shadow-sm hover:border-amber-200">
                <p class="text-xs font-bold uppercase text-amber-600">Pending</p>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ $stats['pending'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-amber-100"><div class="h-1 rounded-full bg-amber-500" style="width: {{ $percent($stats['pending'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.appointments.index', ['status' => 'approved']) }}" class="rounded-xl border border-emerald-100 bg-white p-4 shadow-sm hover:border-emerald-200">
                <p class="text-xs font-bold uppercase text-emerald-600">Approved</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $stats['approved'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-emerald-100"><div class="h-1 rounded-full bg-emerald-500" style="width: {{ $percent($stats['approved'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}" class="rounded-xl border border-green-100 bg-white p-4 shadow-sm hover:border-green-200">
                <p class="text-xs font-bold uppercase text-green-700">Completed</p>
                <p class="mt-2 text-2xl font-bold text-green-800">{{ $stats['completed'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-green-100"><div class="h-1 rounded-full bg-green-700" style="width: {{ $percent($stats['completed'] ?? 0) }}%"></div></div>
            </a>
            <a href="{{ route('admin.appointments.index', ['status' => 'declined']) }}" class="rounded-xl border border-rose-100 bg-white p-4 shadow-sm hover:border-rose-200">
                <p class="text-xs font-bold uppercase text-rose-600">Declined</p>
                <p class="mt-2 text-2xl font-bold text-rose-700">{{ $stats['declined'] ?? 0 }}</p>
                <div class="mt-3 h-1 rounded-full bg-rose-100"><div class="h-1 rounded-full bg-rose-500" style="width: {{ $percent($stats['declined'] ?? 0) }}%"></div></div>
            </a>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <form method="GET" action="{{ route('admin.appointments.index') }}" class="grid gap-3 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-4">
                    <label class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Patient, email, phone, doctor, clinic" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="declined" {{ request('status') === 'declined' ? 'selected' : '' }}>Declined</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">Doctor</label>
                    <select name="doctor" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Doctors</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor }}" {{ request('doctor') === $doctor ? 'selected' : '' }}>{{ $doctor }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>

                <div class="lg:col-span-1">
                    <label class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-100">
                </div>

                <div class="flex gap-2 lg:col-span-2">
                    <button type="submit" class="flex-1 rounded-lg bg-green-700 px-4 py-2 text-sm font-bold text-white hover:bg-green-800">Apply</button>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-sm font-bold text-slate-700 hover:bg-slate-50">Reset</a>
                </div>
            </form>
        </section>

        <section class="grid gap-5 xl:grid-cols-12">
            <aside class="rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-4">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Calendar</h2>
                        <p class="text-xs text-slate-500">Compact monthly trace</p>
                    </div>
                    <a href="{{ $todayMonthUrl }}" class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700 hover:bg-green-100">Today</a>
                </div>

                <div class="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-2 border-b border-slate-100 px-4 py-3">
                    <a href="{{ $previousMonthUrl }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Prev</a>
                    <p class="truncate text-center text-sm font-bold text-slate-900">{{ $calendarMonth->format('F Y') }}</p>
                    <a href="{{ $nextMonthUrl }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Next</a>
                </div>

                <div class="grid grid-cols-2 gap-2 border-b border-slate-100 px-4 py-3 sm:grid-cols-4">
                    @foreach($calendarStatusStyles as $status => $dotClass)
                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500">
                            <span class="h-2 w-2 rounded-full {{ $dotClass }}"></span>
                            {{ ucfirst($status) }} {{ $calendarCounts[$status] ?? 0 }}
                        </div>
                    @endforeach
                </div>

                <div class="space-y-3 p-3 sm:hidden">
                    @forelse($calendarAgendaDays as $day)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $day['date']->format('M d, Y') }}</p>
                                    <p class="text-xs font-medium text-slate-500">{{ $day['date']->format('l') }}</p>
                                </div>
                                <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-600 ring-1 ring-slate-200">
                                    {{ $day['appointments']->count() }} {{ $day['appointments']->count() === 1 ? 'visit' : 'visits' }}
                                </span>
                            </div>

                            <div class="mt-3 space-y-2">
                                @foreach($day['appointments'] as $appointment)
                                    @php
                                        $appointmentStatus = strtolower($appointment->status ?? 'pending');
                                        $appointmentStatusClass = $getStatusClass($appointment->status);
                                    @endphp

                                    <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="block rounded-lg border border-slate-200 bg-white p-3 text-sm shadow-sm">
                                        <span class="flex items-start justify-between gap-3">
                                            <span class="min-w-0">
                                                <span class="block truncate font-bold text-slate-900">{{ $appointment->time ?? 'No time' }} - {{ $appointment->name ?? 'Patient' }}</span>
                                                <span class="mt-1 block truncate text-xs text-slate-500">{{ $appointment->doctor ?? 'No doctor' }}</span>
                                            </span>
                                            <span class="shrink-0 rounded-full border px-2 py-1 text-[10px] font-bold {{ $appointmentStatusClass }}">
                                                {{ ucfirst($appointmentStatus) }}
                                            </span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center">
                            <p class="text-sm font-bold text-slate-700">No appointments this month</p>
                            <p class="mt-1 text-xs text-slate-500">Use Prev or Next to check another month.</p>
                        </div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto sm:block">
                    <div class="min-w-[420px] p-3 xl:min-w-0">
                        <div class="grid grid-cols-7 rounded-t-lg bg-slate-50">
                            @foreach(['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $dayName)
                                <div class="px-1 py-2 text-center text-[11px] font-bold uppercase text-slate-500">{{ $dayName }}</div>
                            @endforeach
                        </div>

                        <div class="overflow-hidden rounded-b-lg border border-slate-100">
                            @foreach($calendarWeeks as $week)
                                <div class="grid grid-cols-7 border-b border-slate-100 last:border-b-0">
                                    @foreach($week as $day)
                                        @php
                                            $isCurrentMonth = $day['date']->isSameMonth($calendarMonth);
                                            $isToday = $day['date']->isToday();
                                            $dayAppointments = $day['appointments'];
                                        @endphp

                                        <div x-data="{ open: false }" class="relative min-h-20 border-r border-slate-100 p-1.5 last:border-r-0 {{ $isCurrentMonth ? 'bg-white' : 'bg-slate-50 text-slate-400' }}">
                                            <button type="button" @click="open = !open" class="h-full w-full rounded-md text-left transition hover:bg-green-50">
                                                <div class="flex items-center justify-between">
                                                    <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $isToday ? 'bg-green-700 text-white' : 'text-slate-700' }}">
                                                        {{ $day['date']->day }}
                                                    </span>
                                                    @if($dayAppointments->count())
                                                        <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">{{ $dayAppointments->count() }}</span>
                                                    @endif
                                                </div>

                                                <div class="mt-2 flex flex-wrap gap-1">
                                                    @foreach($dayAppointments->take(4) as $appointment)
                                                        @php $appointmentStatus = strtolower($appointment->status ?? 'pending'); @endphp
                                                        <span class="h-1.5 w-1.5 rounded-full {{ $calendarStatusStyles[$appointmentStatus] ?? $calendarStatusStyles['pending'] }}"></span>
                                                    @endforeach
                                                    @if($dayAppointments->count() > 4)
                                                        <span class="text-[10px] font-bold text-slate-400">+{{ $dayAppointments->count() - 4 }}</span>
                                                    @endif
                                                </div>
                                            </button>

                                            @if($dayAppointments->count())
                                                <div x-show="open" x-transition @click.outside="open = false" class="absolute left-1 right-1 top-12 z-30 rounded-lg border border-slate-200 bg-white p-2 shadow-xl xl:left-full xl:right-auto xl:top-1 xl:w-64">
                                                    <p class="mb-2 text-[11px] font-bold uppercase text-slate-400">{{ $day['date']->format('M d, Y') }}</p>
                                                    <div class="max-h-56 space-y-1 overflow-y-auto">
                                                        @foreach($dayAppointments as $appointment)
                                                            <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="block rounded-md border border-slate-100 bg-slate-50 p-2 text-xs hover:bg-white">
                                                                <span class="block font-bold text-slate-800">{{ $appointment->time ?? 'No time' }} - {{ $appointment->name ?? 'Patient' }}</span>
                                                                <span class="mt-0.5 block text-slate-500">{{ $appointment->doctor ?? 'No doctor' }} / {{ ucfirst($appointment->status ?? 'pending') }}</span>
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            <div class="rounded-xl border border-slate-200 bg-white shadow-sm xl:col-span-8">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Appointment Panel</h2>
                        <p class="text-xs text-slate-500">{{ $appointments->count() }} shown on this page</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.appointments.index', ['status' => 'pending']) }}" class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 hover:bg-amber-100">Pending</a>
                        <a href="{{ route('admin.appointments.index', ['status' => 'approved']) }}" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">Approved</a>
                        <a href="{{ route('admin.appointments.index', ['status' => 'completed']) }}" class="rounded-lg bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700 hover:bg-green-100">Completed</a>
                    </div>
                </div>

                @if($appointments->count())
                    <div class="hidden overflow-x-auto lg:block">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Patient</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Schedule</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Assignment</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($appointments as $a)
                                    @php
                                        $status = strtolower($a->status ?? 'pending');
                                    @endphp
                                    <tr class="align-top hover:bg-slate-50">
                                        <td class="px-4 py-4">
                                            <div class="flex items-start gap-3">
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-50 text-xs font-bold text-green-700">{{ strtoupper(substr($a->name ?? 'P', 0, 1)) }}</span>
                                                <div class="min-w-0">
                                                    <p class="truncate font-bold text-slate-900">{{ $a->name ?? 'Patient' }}</p>
                                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $a->email ?? 'No email' }}</p>
                                                    <p class="mt-0.5 text-xs text-slate-400">{{ $a->phone ?? 'No phone' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-700">
                                            <p class="font-bold text-slate-900">{{ $a->date ?? 'Date TBD' }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $a->time ?? 'Time TBD' }}</p>
                                            <p class="mt-1 max-w-48 truncate text-xs text-slate-400">{{ $a->clinic_location ?? $a->location ?? 'No location' }}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <form method="POST" action="{{ route('admin.appointments.assignment', $a) }}" class="grid min-w-48 gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="assigned_staff_id" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-700">
                                                    <option value="">Unassigned</option>
                                                    @foreach($staffMembers as $staff)
                                                        <option value="{{ $staff->id }}" {{ (int) $a->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                                                    @endforeach
                                                </select>
                                                <select name="doctor" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-700">
                                                    <option value="">Select Doctor</option>
                                                    @foreach($doctors as $doctor)
                                                        <option value="{{ $doctor }}" {{ $a->doctor === $doctor ? 'selected' : '' }}>{{ $doctor }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="rounded-lg bg-slate-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-slate-800">Save Assignment</button>
                                            </form>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold whitespace-nowrap {{ $getStatusClass($a->status) }}">{{ ucfirst($a->status ?? 'pending') }}</span>
                                            @if($a->admin_note)
                                                <p class="mt-2 max-w-44 text-xs leading-5 text-slate-500">{{ $a->admin_note }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                                <a href="{{ route('admin.appointments.show', $a->id) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 whitespace-nowrap">View</a>
                                                @if($status === 'pending')
                                                    <form method="POST" action="{{ route('admin.appointments.approve', $a->id) }}">@csrf
                                                        <button type="submit" title="Approve" aria-label="Approve" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-700 text-white hover:bg-green-800">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.appointments.decline', $a->id) }}">@csrf
                                                        <button type="submit" title="Decline" aria-label="Decline" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-white text-rose-600 hover:bg-rose-50">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.appointments.destroy', $a->id) }}">@csrf @method('DELETE')
                                                        <button type="submit" title="Delete" aria-label="Delete" onclick="return confirm('Delete this appointment?')" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-red-200 bg-red-50 text-red-700 hover:bg-red-100">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                                        </button>
                                                    </form>
                                                @elseif($status === 'approved')
                                                    <form method="POST" action="{{ route('admin.appointments.complete', $a->id) }}">@csrf<button class="rounded-lg bg-green-700 px-3 py-1.5 text-xs font-bold text-white hover:bg-green-800">Complete</button></form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-3 p-4 lg:hidden">
                        @foreach($appointments as $a)
                            @php
                                $status = strtolower($a->status ?? 'pending');
                            @endphp
                            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $a->name ?? 'Patient' }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ $a->email ?? 'No email' }}</p>
                                        <p class="mt-2 text-sm font-semibold text-slate-800">{{ $a->date ?? 'Date TBD' }} {{ $a->time ?? '' }}</p>
                                    </div>
                                    <span class="rounded-full border px-3 py-1 text-xs font-bold {{ $getStatusClass($a->status) }}">{{ ucfirst($a->status ?? 'pending') }}</span>
                                </div>

                                <form method="POST" action="{{ route('admin.appointments.assignment', $a) }}" class="mt-4 grid gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="assigned_staff_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                                        <option value="">Unassigned</option>
                                        @foreach($staffMembers as $staff)
                                            <option value="{{ $staff->id }}" {{ (int) $a->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>{{ $staff->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="doctor" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                                        <option value="">Select Doctor</option>
                                        @foreach($doctors as $doctor)
                                            <option value="{{ $doctor }}" {{ $a->doctor === $doctor ? 'selected' : '' }}>{{ $doctor }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-slate-700 px-3 py-2 text-sm font-bold text-white">Save Assignment</button>
                                </form>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <a href="{{ route('admin.appointments.show', $a->id) }}" class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-center text-sm font-bold text-slate-700">View</a>
                                    @if($status === 'pending')
                                        <form method="POST" action="{{ route('admin.appointments.approve', $a->id) }}" class="flex items-center gap-2">@csrf
                                            <button type="submit" title="Approve" aria-label="Approve" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-green-700 text-white hover:bg-green-800">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.appointments.decline', $a->id) }}" class="flex items-center gap-2">@csrf
                                            <button type="submit" title="Decline" aria-label="Decline" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-rose-600 hover:bg-rose-50">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </form>
                                    @elseif($status === 'approved')
                                        <form method="POST" action="{{ route('admin.appointments.complete', $a->id) }}" class="flex-1">@csrf<button class="w-full rounded-lg bg-green-700 px-3 py-2 text-sm font-bold text-white">Complete</button></form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-100 bg-slate-50 px-4 py-3">
                        {{ $appointments->links() }}
                    </div>
                @else
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-sm font-bold text-green-700">0</div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">No appointments found</h3>
                        <p class="mt-1 text-sm text-slate-500">Try changing filters or wait for new appointment requests.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
