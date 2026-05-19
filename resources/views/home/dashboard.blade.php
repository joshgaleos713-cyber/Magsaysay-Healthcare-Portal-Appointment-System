@extends('layouts.user')

@section('content')
@php
    $appointments = collect($appointments ?? []);
    $records = collect($records ?? []);
    $messages = collect($messages ?? []);
    $prescriptions = collect($prescriptions ?? []);
    $notifications = collect($notifications ?? []);

    $pendingAppointments = $appointments->where('status', 'pending')->count();
    $approvedAppointments = $appointments->where('status', 'approved')->count();
    $completedAppointments = $appointments->where('status', 'completed')->count();
    $unreadMessages = $messages->whereNull('read_at')->count();
    $unreadNotifications = $notifications->whereNull('read_at')->count();
    $nextAppointment = $appointments->sortBy('date')->first();
@endphp

<div class="min-h-screen bg-green-50/50">
    <section class="relative -mx-4 -mt-4 overflow-hidden bg-green-800 px-4 py-8 text-white shadow-sm sm:-mx-6 sm:-mt-6 sm:px-6 sm:py-9">
        <div class="absolute inset-0 opacity-25">
            <div class="h-full w-full" style="background-image: linear-gradient(135deg, rgba(255,255,255,.18) 0 18%, transparent 18% 38%, rgba(255,255,255,.12) 38% 52%, transparent 52%), linear-gradient(45deg, transparent 0 52%, rgba(15,23,42,.28) 52% 64%, transparent 64%); background-size: 360px 180px, 420px 210px;"></div>
        </div>

        <div class="relative mx-auto flex max-w-7xl flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
                <p class="mt-1 text-sm text-green-100">Welcome to your Magsaysay Healthcare portal.</p>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl space-y-6 py-6">
        @if(session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        <section class="grid gap-5 lg:grid-cols-12">
            <div class="grid gap-0 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm sm:grid-cols-2 lg:col-span-4">
                <a href="{{ route('appointments.index') }}" class="flex min-w-0 items-center gap-4 border-b border-slate-200 p-4 transition hover:bg-slate-50 sm:gap-5 sm:border-r sm:p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-green-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <span>
                        <span class="block text-xl font-bold text-slate-700">{{ $appointments->count() }}</span>
                        <span class="text-xs font-medium text-slate-400">Appointments</span>
                    </span>
                </a>
                <a href="{{ route('records.index') }}" class="flex min-w-0 items-center gap-4 border-b border-slate-200 p-4 transition hover:bg-slate-50 sm:gap-5 sm:p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span>
                        <span class="block text-xl font-bold text-slate-700">{{ $records->count() }}</span>
                        <span class="text-xs font-medium text-slate-400">Medical Records</span>
                    </span>
                </a>
                <a href="{{ route('prescriptions.index') }}" class="flex min-w-0 items-center gap-4 p-4 transition hover:bg-slate-50 sm:gap-5 sm:border-r sm:p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15.4a4 4 0 00-5.6 0L12 17.2l-1.8-1.8a4 4 0 10-5.6 5.6l1.8 1.8a4 4 0 005.6 0l.1-.1.1.1a4 4 0 005.6 0l1.8-1.8a4 4 0 000-5.6z"/></svg>
                    </span>
                    <span>
                        <span class="block text-xl font-bold text-slate-700">{{ $prescriptions->count() }}</span>
                        <span class="text-xs font-medium text-slate-400">Prescriptions</span>
                    </span>
                </a>
                <a href="{{ route('messages.index') }}" class="flex min-w-0 items-center gap-4 p-4 transition hover:bg-slate-50 sm:gap-5 sm:p-5">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-50 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.4-4 8-9 8a10 10 0 01-4.3-.9L3 20l1.4-3.7A7.6 7.6 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z"/></svg>
                    </span>
                    <span>
                        <span class="block text-xl font-bold text-slate-700">{{ $unreadMessages }}</span>
                        <span class="text-xs font-medium text-slate-400">Unread Messages</span>
                    </span>
                </a>
            </div>

            <div class="grid gap-4 lg:col-span-4">
                <a href="{{ route('notifications.user') }}" class="flex min-w-0 items-center overflow-hidden rounded-lg bg-emerald-500 text-white shadow-sm transition hover:bg-emerald-600">
                    <span class="flex h-full w-16 shrink-0 items-center justify-center bg-emerald-600/45 sm:w-20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/></svg>
                    </span>
                    <span class="px-5 py-4">
                        <span class="block text-xl font-bold">{{ $unreadNotifications }}</span>
                        <span class="text-xs font-medium text-emerald-50">Unread Notifications</span>
                    </span>
                </a>
                <a href="{{ route('records.index') }}" class="flex min-w-0 items-center overflow-hidden rounded-lg bg-green-600 text-white shadow-sm transition hover:bg-green-700">
                    <span class="flex h-full w-16 shrink-0 items-center justify-center bg-green-700/45 sm:w-20">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z"/></svg>
                    </span>
                    <span class="px-5 py-4">
                        <span class="block text-xl font-bold">{{ $records->count() }}</span>
                        <span class="text-xs font-medium text-green-50">Medical Records</span>
                    </span>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-4">
                <div class="rounded-lg bg-white p-5 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">Approved</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $approvedAppointments }}</p>
                    <p class="mt-1 text-xs text-slate-400">Confirmed Appointments</p>
                </div>
                <div class="rounded-lg bg-white p-5 text-center shadow-sm">
                    <p class="text-sm font-bold text-slate-500">Pending</p>
                    <p class="mt-2 text-3xl font-bold text-amber-500">{{ $pendingAppointments }}</p>
                    <p class="mt-1 text-xs text-slate-400">Awaiting Approval</p>
                </div>
                <div class="rounded-lg bg-amber-500 p-5 text-white shadow-sm">
                    <p class="text-sm font-semibold text-amber-50">Records</p>
                    <p class="mt-2 text-2xl font-bold">{{ $records->count() }}</p>
                    <p class="mt-1 text-xs text-amber-50">Uploaded Documents</p>
                </div>
                <div class="rounded-lg bg-emerald-500 p-5 text-white shadow-sm">
                    <p class="text-sm font-semibold text-emerald-50">Completed</p>
                    <p class="mt-2 text-2xl font-bold">{{ $completedAppointments }}</p>
                    <p class="mt-1 text-xs text-emerald-50">Finished Visits</p>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-lg bg-white shadow-sm lg:col-span-6">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-sm font-bold text-slate-700">Appointment Performance</h2>
                    <a href="{{ route('appointments.create') }}" class="text-xs font-bold text-green-700 hover:text-green-800">Book New</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($appointments->take(5) as $appointment)
                        @php
                            $status = strtolower($appointment->status ?? 'pending');
                            $statusColor = match($status) {
                                'approved' => 'text-emerald-600',
                                'completed' => 'text-green-700',
                                'declined' => 'text-rose-600',
                                default => 'text-amber-600',
                            };
                        @endphp
                        <div class="flex items-center justify-between gap-4 px-5 py-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">
                                    {{ strtoupper(substr($appointment->doctor ?? 'DR', 0, 1)) }}
                                </span>
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-bold text-slate-700">{{ $appointment->doctor ?? 'Doctor not assigned' }}</span>
                                    <span class="mt-1 block truncate text-xs text-slate-400">{{ $appointment->date ?? 'Date TBD' }} {{ $appointment->time ?? '' }}</span>
                                </span>
                            </div>
                            <span class="shrink-0 text-sm font-bold {{ $statusColor }}">{{ ucfirst($appointment->status ?? 'pending') }}</span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center text-sm text-slate-400">No appointments yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-6">
                <a href="{{ route('records.index') }}" class="rounded-lg bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-bold text-slate-500">Medical Records</p>
                    <p class="mt-2 text-3xl font-bold text-slate-700">{{ $records->count() }}</p>
                    <p class="mt-1 text-xs text-slate-400">Files and health documents</p>
                </a>
                <a href="{{ route('prescriptions.index') }}" class="rounded-lg bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-bold text-slate-500">Prescriptions</p>
                    <p class="mt-2 text-3xl font-bold text-slate-700">{{ $prescriptions->count() }}</p>
                    <p class="mt-1 text-xs text-slate-400">Current medication list</p>
                </a>
                <a href="{{ route('messages.index') }}" class="rounded-lg bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-bold text-slate-500">Messages</p>
                    <p class="mt-2 text-3xl font-bold text-slate-700">{{ $messages->count() }}</p>
                    <p class="mt-1 text-xs text-slate-400">Clinic conversations</p>
                </a>
                <a href="{{ route('profile.edit') }}" class="rounded-lg bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-bold text-slate-500">Profile</p>
                    <p class="mt-2 truncate text-xl font-bold text-slate-700">{{ auth()->user()->name ?? 'Patient' }}</p>
                    <p class="mt-1 text-xs text-slate-400">Personal information</p>
                </a>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-700">Next Appointment</h2>
                @if($nextAppointment)
                    <p class="mt-4 text-lg font-bold text-slate-800">{{ $nextAppointment->doctor ?? 'Doctor not assigned' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $nextAppointment->date ?? 'Date TBD' }} {{ $nextAppointment->time ?? '' }}</p>
                    <p class="mt-3 inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">{{ ucfirst($nextAppointment->status ?? 'pending') }}</p>
                @else
                    <p class="mt-4 text-sm text-slate-400">No upcoming appointment.</p>
                @endif
            </div>

            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-700">Recent Record</h2>
                @if($records->first())
                    <p class="mt-4 text-lg font-bold text-slate-800">{{ $records->first()->title ?? 'Medical Record' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $records->first()->type ?? 'Document' }}</p>
                    <p class="mt-3 text-xs font-semibold text-slate-400">{{ $records->first()->date ?? optional($records->first()->created_at)->format('M d, Y') }}</p>
                @else
                    <p class="mt-4 text-sm text-slate-400">No medical records uploaded.</p>
                @endif
            </div>

            <div class="rounded-lg bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-700">Quick Actions</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a href="{{ route('appointments.create') }}" class="rounded-lg bg-green-50 px-3 py-3 text-center text-xs font-bold text-green-700 hover:bg-green-100">Book</a>
                    <a href="{{ route('records.index') }}" class="rounded-lg bg-emerald-50 px-3 py-3 text-center text-xs font-bold text-emerald-700 hover:bg-emerald-100">Records</a>
                    <a href="{{ route('prescriptions.index') }}" class="rounded-lg bg-amber-50 px-3 py-3 text-center text-xs font-bold text-amber-700 hover:bg-amber-100">Prescriptions</a>
                    <a href="{{ route('notifications.user') }}" class="rounded-lg bg-slate-100 px-3 py-3 text-center text-xs font-bold text-slate-700 hover:bg-slate-200">Alerts</a>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
