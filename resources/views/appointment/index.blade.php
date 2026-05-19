@extends('layouts.user')

@php
    $isApplicationsView = request()->routeIs('appointments.index');
    $appointmentApplications = collect($appointments ?? []);
    $bookedDoctorSlots = $bookedDoctorSlots ?? [];
    $bookedTimeSlots = $bookedTimeSlots ?? [];
    $appointmentTimeSlots = $appointmentTimeSlots ?? [
        '8:00 AM - 9:00 AM',
        '9:00 AM - 10:00 AM',
        '10:00 AM - 11:00 AM',
        '11:00 AM - 12:00 PM',
        '1:00 PM - 2:00 PM',
        '2:00 PM - 3:00 PM',
        '3:00 PM - 4:00 PM',
        '4:00 PM - 5:00 PM',
    ];
    $appointmentGroups = [
        'pending' => [
            'title' => 'Pending Requests',
            'description' => 'Appointments waiting for admin review.',
            'empty' => 'No pending appointment requests.',
            'class' => 'border-amber-200 bg-amber-50 text-amber-700',
            'accent' => 'bg-amber-500',
        ],
        'approved' => [
            'title' => 'Approved Appointments',
            'description' => 'Confirmed appointments ready for your visit.',
            'empty' => 'No approved appointments yet.',
            'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
            'accent' => 'bg-emerald-500',
        ],
        'declined' => [
            'title' => 'Declined Requests',
            'description' => 'Requests that were declined by the clinic.',
            'empty' => 'No declined appointment requests.',
            'class' => 'border-red-200 bg-red-50 text-red-700',
            'accent' => 'bg-red-500',
        ],
        'completed' => [
            'title' => 'Appointment History',
            'description' => 'Completed visits and past appointment records.',
            'empty' => 'No completed appointments yet.',
            'class' => 'border-green-200 bg-green-50 text-green-700',
            'accent' => 'bg-green-600',
        ],
    ];
@endphp

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50/50 via-white to-emerald-50/30">
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:space-y-8 sm:px-6 sm:py-8 lg:px-8">
        <!-- Hero Section -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-green-800 via-green-700 to-emerald-600 px-4 py-8 text-white shadow-2xl sm:px-6 sm:py-12 lg:px-10">
            <!-- Decorative Elements -->
            <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 left-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute right-20 top-1/2 h-32 w-32 rounded-full bg-emerald-400/20 blur-2xl"></div>
            
            <!-- Animated Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>

            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider backdrop-blur-sm">
                            Patient Portal
                        </span>
                        <span class="rounded-full bg-emerald-400/30 px-3 py-1.5 text-xs font-medium backdrop-blur-sm">
                            Online Booking
                        </span>
                    </div>
                    <h1 class="text-3xl font-bold sm:text-4xl md:text-5xl lg:text-6xl">
                        Book Your<br>
                        <span class="text-emerald-200">Appointment</span>
                    </h1>
                    <p class="max-w-xl text-sm text-green-50/90 md:text-lg">
                        Schedule your visit quickly and securely. Your account information is automatically used for this request.
                    </p>
                </div>

                <div class="grid w-full grid-cols-2 gap-3 sm:grid-cols-4 lg:w-auto lg:grid-cols-2">
                    <a href="{{ route('dashboard') }}" 
                       class="group rounded-2xl bg-white/10 px-5 py-4 text-center backdrop-blur-sm transition-all hover:bg-white/20 hover:scale-105 hover:shadow-lg">
                        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 group-hover:bg-white/30 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Dashboard</span>
                    </a>
                    <a href="{{ route('appointments.index') }}" 
                       class="group rounded-2xl bg-white/10 px-5 py-4 text-center backdrop-blur-sm transition-all hover:bg-white/20 hover:scale-105 hover:shadow-lg">
                        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 group-hover:bg-white/30 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Appointments</span>
                    </a>
                    <a href="{{ route('messages.index') }}" 
                       class="group rounded-2xl bg-white/10 px-5 py-4 text-center backdrop-blur-sm transition-all hover:bg-white/20 hover:scale-105 hover:shadow-lg">
                        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 group-hover:bg-white/30 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Messages</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" 
                       class="group rounded-2xl bg-white/10 px-5 py-4 text-center backdrop-blur-sm transition-all hover:bg-white/20 hover:scale-105 hover:shadow-lg">
                        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 group-hover:bg-white/30 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Profile</span>
                    </a>
                </div>
            </div>
        </section>

        @if($isApplicationsView)
            <section class="space-y-5">
                <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-green-700">Appointment Applications</p>
                        <h2 class="mt-2 text-2xl font-bold text-slate-900">My Appointment Applications</h2>
                        <p class="mt-1 text-sm text-slate-500">View your submitted appointment requests and follow their review status.</p>
                    </div>

                    <a href="{{ route('appointments.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-green-700/20 transition hover:bg-green-800">
                        New Appointment
                    </a>
                </div>

                @if($appointmentApplications->count())
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach($appointmentGroups as $statusKey => $group)
                            <a href="#appointments-{{ $statusKey }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-green-200 hover:shadow-md">
                                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $group['title'] }}</p>
                                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $appointmentApplications->filter(fn ($item) => strtolower($item->status ?? 'pending') === $statusKey)->count() }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $group['description'] }}</p>
                            </a>
                        @endforeach
                    </div>

                    <div class="space-y-6">
                        @foreach($appointmentGroups as $statusKey => $group)
                            @php
                                $groupedApplications = $appointmentApplications->filter(fn ($item) => strtolower($item->status ?? 'pending') === $statusKey);
                            @endphp

                            <section id="appointments-{{ $statusKey }}" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="h-2.5 w-2.5 rounded-full {{ $group['accent'] }}"></span>
                                            <h3 class="text-lg font-bold text-slate-900">{{ $group['title'] }}</h3>
                                        </div>
                                        <p class="mt-1 text-sm text-slate-500">{{ $group['description'] }}</p>
                                    </div>
                                    <span class="w-fit rounded-full border px-3 py-1 text-xs font-bold {{ $group['class'] }}">
                                        {{ $groupedApplications->count() }} {{ $groupedApplications->count() === 1 ? 'record' : 'records' }}
                                    </span>
                                </div>

                                @if($groupedApplications->count())
                                    <div class="divide-y divide-slate-100">
                                        @foreach($groupedApplications as $application)
                                            <article class="grid gap-4 px-5 py-4 lg:grid-cols-12 lg:items-center">
                                                <div class="lg:col-span-4">
                                                    <p class="font-bold text-slate-900">{{ $application->doctor ?? 'Any available doctor' }}</p>
                                                    <p class="mt-1 text-xs text-slate-500">Application #{{ str_pad($application->id, 5, '0', STR_PAD_LEFT) }}</p>
                                                    <p class="mt-1 text-xs text-slate-400">Submitted {{ $application->created_at && $application->created_at instanceof \Carbon\Carbon ? $application->created_at->format('M d, Y h:i A') : 'recently' }}</p>
                                                </div>

                                                <div class="grid gap-3 sm:grid-cols-3 lg:col-span-5">
                                                    <div class="rounded-xl bg-slate-50 px-3 py-2">
                                                        <p class="text-xs font-bold uppercase text-slate-400">Date</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $application->date ?? 'No date' }}</p>
                                                    </div>
                                                    <div class="rounded-xl bg-slate-50 px-3 py-2">
                                                        <p class="text-xs font-bold uppercase text-slate-400">Time</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $application->time ?? 'No time' }}</p>
                                                    </div>
                                                    <div class="rounded-xl bg-slate-50 px-3 py-2">
                                                        <p class="text-xs font-bold uppercase text-slate-400">Service</p>
                                                        <p class="mt-1 truncate text-sm font-semibold text-slate-800">{{ $application->location ?? 'Not specified' }}</p>
                                                    </div>
                                                </div>

                                                <div class="lg:col-span-3 lg:text-right">
                                                    <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $group['class'] }}">
                                                        {{ ucfirst($application->status ?? 'pending') }}
                                                    </span>
                                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $application->admin_note ?? 'Waiting for admin review.' }}</p>
                                                    <a href="{{ route('messages.index') }}" class="mt-3 inline-flex rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-green-300 hover:bg-green-50 hover:text-green-700">
                                                        Message Clinic
                                                    </a>
                                                    <button type="button" class="appointment-slip-print mt-3 inline-flex rounded-xl bg-green-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-800" data-slip-id="appointment-slip-{{ $application->id }}">
                                                        Proof of Appointment
                                                    </button>
                                                </div>

                                                <div id="appointment-slip-{{ $application->id }}" class="appointment-print-slip hidden lg:col-span-12">
                                                    <div class="mx-auto max-w-xl border border-slate-300 p-6 text-slate-900">
                                                        <div class="border-b border-slate-300 pb-4 text-center">
                                                            <p class="text-sm font-bold uppercase tracking-wide">Magsaysay Healthcare</p>
                                                            <h2 class="mt-1 text-xl font-bold">Proof of Appointment</h2>
                                                            <p class="mt-1 text-xs">Slip #{{ str_pad($application->id, 5, '0', STR_PAD_LEFT) }}</p>
                                                        </div>
                                                        <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                                                            <p><span class="font-bold">Patient:</span><br>{{ $application->name }}</p>
                                                            <p><span class="font-bold">Phone:</span><br>{{ $application->phone ?? 'Not provided' }}</p>
                                                            <p><span class="font-bold">Date:</span><br>{{ $application->date }}</p>
                                                            <p><span class="font-bold">Time:</span><br>{{ $application->time }}</p>
                                                            <p><span class="font-bold">Doctor:</span><br>{{ $application->doctor ?? 'Any available doctor' }}</p>
                                                            <p><span class="font-bold">Status:</span><br>{{ ucfirst($application->status ?? 'pending') }}</p>
                                                            <p class="col-span-2"><span class="font-bold">Service:</span><br>{{ $application->location ?? 'Not specified' }}</p>
                                                            <p class="col-span-2"><span class="font-bold">Clinic:</span><br>{{ $application->clinic_location ?? 'Not specified' }}</p>
                                                        </div>
                                                        <div class="mt-6 border-t border-slate-300 pt-3 text-xs text-slate-600">
                                                            Printed {{ now()->format('M d, Y h:i A') }}
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($application->notes || $application->clinic_location)
                                                    <div class="rounded-xl border border-slate-100 bg-slate-50 px-3 py-2 text-sm text-slate-600 lg:col-span-12">
                                                        @if($application->clinic_location)
                                                            <p><span class="font-bold text-slate-700">Clinic:</span> {{ $application->clinic_location }}</p>
                                                        @endif
                                                        @if($application->notes)
                                                            <p class="mt-1"><span class="font-bold text-slate-700">Notes:</span> {{ $application->notes }}</p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </article>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="px-5 py-8 text-center text-sm text-slate-500">{{ $group['empty'] }}</div>
                                @endif
                            </section>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 text-sm font-bold text-green-700">
                            0
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">No appointment applications yet</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Submit an appointment request first, then your application card will appear here for tracking.</p>
                        <a href="{{ route('appointments.create') }}" class="mt-5 inline-flex items-center justify-center rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800">
                            Book Appointment
                        </a>
                    </div>
                @endif
            </section>
        @endif

        @unless($isApplicationsView)
        <!-- Main Content Grid -->
        <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_22rem]">
            <!-- Form Section -->
            <div class="space-y-5">
                <!-- Progress Steps -->
                <div class="rounded-2xl border border-green-100 bg-white p-4 shadow-sm">
                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-green-700">Request flow</p>
                    <div class="grid gap-3 sm:flex sm:items-center sm:gap-4">
                        <div class="flex items-center gap-2">
                            <div id="step1-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-green-700 text-sm font-bold text-white">1</div>
                            <span class="text-sm font-semibold text-slate-800">Details</span>
                        </div>
                        <div class="hidden h-px flex-1 bg-green-200 sm:block"></div>
                        <div class="flex items-center gap-2">
                            <div id="step2-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-600">2</div>
                            <span class="text-sm font-medium text-slate-500">Review</span>
                        </div>
                        <div class="hidden h-px flex-1 bg-slate-200 sm:block"></div>
                        <div class="flex items-center gap-2">
                            <div id="step3-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-600">3</div>
                            <span class="text-sm font-medium text-slate-500">Confirmation</span>
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="rounded-3xl border border-green-100 bg-white shadow-lg shadow-green-100/20 transition-all hover:shadow-xl">
                    <div class="border-b border-green-100 bg-gradient-to-r from-green-50 to-white p-4 sm:p-6">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-green-700">New appointment</p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-800">Appointment Request Form</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Fill in the appointment details below. Your registered name and email will be used automatically.
                            </p>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 lg:p-7">

                    @if (session('status'))
                        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                            <svg class="h-5 w-5 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-medium text-emerald-700">{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4">
                            <div class="flex items-center gap-2 mb-3">
                                <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-semibold text-red-800">Please fix the following errors:</p>
                            </div>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm text-red-700">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('appointments.store') }}" class="grid gap-4 md:grid-cols-2" id="appointmentForm" onsubmit="return validateForm()">
                        @csrf

                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">

                        <!-- Step 1: Details -->
                        <div id="step1" class="step md:col-span-2">
                            <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <p class="text-sm font-bold text-slate-900">Patient details</p>
                                <p class="mt-1 text-xs text-slate-500">Your account identity is locked to keep this request accurate.</p>
                            </div>

                        <!-- Full Name -->
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Full Name
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ auth()->user()->name ?? '' }}"
                                    readonly
                                    class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-700 shadow-sm cursor-not-allowed focus:outline-none"
                                >
                                <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-slate-400 flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Auto-filled from your account
                            </p>
                        </div>

                        <!-- Email -->
                        <div class="space-y-2">
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Email Address
                            </label>
                            <div class="relative">
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ auth()->user()->email ?? '' }}"
                                    readonly
                                    class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-700 shadow-sm cursor-not-allowed focus:outline-none"
                                >
                                <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-slate-400 flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Linked to your portal account
                            </p>
                        </div>

                        <!-- Phone -->
                        <div class="space-y-2">
                            <label for="phone" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                Phone Number
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                                value="{{ old('phone') }}"
                                placeholder="09XXXXXXXXX"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            >
                        </div>

                        <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <p class="text-sm font-bold text-slate-900">Schedule</p>
                            <p class="mt-1 text-xs text-slate-500">Choose your preferred date and time. Final confirmation is handled by the clinic.</p>
                        </div>

                        <!-- Appointment Date -->
                        <div class="space-y-2">
                            <label for="date" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Appointment Date
                            </label>
                            <input
                                type="date"
                                id="date"
                                name="date"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                                value="{{ old('date') }}"
                                min="{{ date('Y-m-d') }}"
                            >
                        </div>

                        <!-- Preferred Time -->
                        <div class="space-y-2">
                            <label for="time" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Preferred Time
                            </label>
                            <select
                                id="time"
                                name="time"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                            >
                                <option value="">Select preferred time</option>
                                <optgroup label="Morning">
                                    @foreach(array_slice($appointmentTimeSlots, 0, 4) as $slot)
                                        <option value="{{ $slot }}" {{ old('time') == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Afternoon">
                                    @foreach(array_slice($appointmentTimeSlots, 4) as $slot)
                                        <option value="{{ $slot }}" {{ old('time') == $slot ? 'selected' : '' }}>{{ $slot }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                            <p id="time_slot_notice" class="hidden text-xs font-semibold text-red-600">This time is already full. Please choose another schedule.</p>
                        </div>

                        <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <p class="text-sm font-bold text-slate-900">Care details</p>
                            <p class="mt-1 text-xs text-slate-500">Tell us what service you need and where you prefer to be assisted.</p>
                        </div>

                        <!-- Service Needed -->
                        <div class="space-y-2">
                            <label for="service_select" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                </svg>
                                Service Needed
                            </label>
                            <select
                                id="service_select"
                                name="location"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                            >
                                <option value="">Select service</option>
                                <optgroup label="Community Health Services">
                                    <option value="General Medical Services" {{ old('location') == 'General Medical Services' ? 'selected' : '' }}>General Medical Services</option>
                                    <option value="Vaccination / Immunization" {{ old('location') == 'Vaccination / Immunization' ? 'selected' : '' }}>Vaccination / Immunization</option>
                                    <option value="Anti-Rabies & Animal Bite Treatment" {{ old('location') == 'Anti-Rabies & Animal Bite Treatment' ? 'selected' : '' }}>Anti-Rabies & Animal Bite Treatment</option>
                                    <option value="Maternal & Child Health" {{ old('location') == 'Maternal & Child Health' ? 'selected' : '' }}>Maternal & Child Health</option>
                                    <option value="Family Planning" {{ old('location') == 'Family Planning' ? 'selected' : '' }}>Family Planning</option>
                                    <option value="Nutrition Services" {{ old('location') == 'Nutrition Services' ? 'selected' : '' }}>Nutrition Services</option>
                                    <option value="Disease Prevention & Control" {{ old('location') == 'Disease Prevention & Control' ? 'selected' : '' }}>Disease Prevention & Control</option>
                                    <option value="Basic Laboratory Services" {{ old('location') == 'Basic Laboratory Services' ? 'selected' : '' }}>Basic Laboratory Services</option>
                                    <option value="Dental Services" {{ old('location') == 'Dental Services' ? 'selected' : '' }}>Dental Services</option>
                                    <option value="Special Programs" {{ old('location') == 'Special Programs' ? 'selected' : '' }}>Special Programs</option>
                                </optgroup>
                            </select>
                        </div>

                        <!-- Preferred Doctor -->
                        <div class="md:col-span-2 space-y-2">
                            <label for="doctor" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Preferred Doctor
                            </label>
                             <select
                                 id="doctor"
                                 name="doctor"
                                 class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                             >
                                 <option value="">No preference (Any available doctor)</option>
                                 <option value="Dr. Jhon Christoper Potestas" {{ old('doctor') == 'Dr. Jhon Christoper Potestas' ? 'selected' : '' }}>
                                     Dr. Jhon Christoper Potestas - General Medical Officer
                                 </option>
                                 <option value="Dr. Ker Jubahib" {{ old('doctor') == 'Dr. Ker Jubahib' ? 'selected' : '' }}>
                                     Dr. Ker Jubahib - Maternal & Child Health Physician
                                 </option>
                                 <option value="Dr. Van April Constantino" {{ old('doctor') == 'Dr. Van April Constantino' ? 'selected' : '' }}>
                                     Dr. Van April Constantino - Public Health & Disease Prevention Physician
                                 </option>
                             </select>
                        </div>

                        <!-- Clinic Location -->
                        <div class="md:col-span-2 space-y-2">
                            <label for="clinic_location" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Clinic Location
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    id="clinic_location"
                                    name="clinic_location"
                                    autocomplete="off"
                                    value="{{ old('clinic_location') }}"
                                    placeholder="Search address or place..."
                                    class="w-full rounded-2xl border border-slate-300 bg-white pl-10 pr-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all"
                                >
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <div
                                    id="location_results"
                                    class="absolute z-20 mt-2 hidden max-h-64 w-full overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl"
                                ></div>
                            </div>
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Start typing to search for locations
                            </p>
                        </div>

                        <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <p class="text-sm font-bold text-slate-900">Additional notes</p>
                            <p class="mt-1 text-xs text-slate-500">Add symptoms, concerns, or instructions that will help staff prepare.</p>
                        </div>

                        <!-- Notes -->
                        <div class="md:col-span-2 space-y-2">
                            <label for="notes" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Reason / Notes
                            </label>
                            <textarea
                                id="notes"
                                name="notes"
                                rows="5"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 transition-all resize-none"
                                placeholder="Describe your symptoms, concern, or reason for consultation..."
                            >{{ old('notes') }}</textarea>
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Max 500 characters
                            </p>
                        </div>
                        </div>

                        <!-- Step 2: Review -->
                        <div id="step2" class="step hidden md:col-span-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                                <h3 class="mb-4 text-lg font-bold text-slate-900">Review Your Appointment Request</h3>
                                <div class="space-y-4 text-sm">
                                    <div class="grid gap-4 md:grid-cols-2">
                                        <div><strong>Full Name:</strong> <span id="review-name">-</span></div>
                                        <div><strong>Email:</strong> <span id="review-email">-</span></div>
                                        <div><strong>Phone:</strong> <span id="review-phone">-</span></div>
                                        <div><strong>Preferred Date:</strong> <span id="review-date">-</span></div>
                                        <div><strong>Preferred Time:</strong> <span id="review-time">-</span></div>
                                        <div><strong>Service Needed:</strong> <span id="review-service">-</span></div>
                                        <div><strong>Preferred Doctor:</strong> <span id="review-doctor">-</span></div>
                                        <div><strong>Clinic Location:</strong> <span id="review-location">-</span></div>
                                    </div>
                                    <div><strong>Notes:</strong> <span id="review-notes">-</span></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div id="step3" class="step hidden md:col-span-2">
                            <div class="rounded-2xl border border-green-100 bg-green-50/60 p-6">
                                <h3 class="mb-4 text-lg font-bold text-slate-900">Confirm Your Appointment Request</h3>
                                <p class="text-sm text-slate-600 mb-6">
                                    Please review all information carefully. Once submitted, your appointment request will be reviewed by the clinic staff.
                                </p>

                                <!-- Confirmation Checkbox -->
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            id="confirmation-checkbox"
                                            class="mt-1 h-4 w-4 rounded border-slate-300 text-green-600 focus:ring-green-500 focus:ring-2"
                                        >
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-slate-900">I confirm that all information provided is accurate</p>
                                            <p class="mt-1 text-xs text-slate-500">By checking this box, I acknowledge that I have reviewed my appointment details and agree to the clinic's terms for appointment requests.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="md:col-span-2 flex justify-between mb-4">
                            <button type="button" id="prevBtn" class="hidden rounded-2xl bg-slate-300 px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-400" onclick="prevStep()">
                                Previous
                            </button>
                            <button type="button" id="nextBtn" class="rounded-2xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0" onclick="nextStep()">
                                Next
                            </button>
                        </div>

                        <!-- Submit Section -->
                        <div class="md:col-span-2 flex flex-col gap-4 rounded-2xl border border-green-100 bg-green-50/60 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-5 text-slate-600">
                                By submitting, your appointment request will be saved under your registered portal account.
                            </p>
                            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                                <button
                                    type="reset"
                                    class="rounded-2xl border border-slate-300 bg-white px-6 py-3 text-sm font-medium text-slate-700 transition-all hover:border-slate-400 hover:bg-slate-50"
                                >
                                    Clear Form
                                </button>
                                <button
                                    type="submit"
                                    id="submitBtn"
                                    disabled
                                    class="hidden inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-300 px-8 py-3 text-sm font-semibold text-slate-500 shadow-lg shadow-slate-300/20 transition-all cursor-not-allowed"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Submit Appointment Request
                                </button>
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-4 xl:sticky xl:top-24 xl:self-start">
                <!-- Appointment Tips -->
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                            <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Appointment Tips</h3>
                    </div>
                    <div class="space-y-2">
                        <div class="rounded-2xl bg-green-50 p-3 border border-green-100">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-green-800">Use Your Account</p>
                                    <p class="mt-1 text-xs text-slate-600">Your portal identity is linked to this request automatically.</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-green-50 p-3 border border-green-100">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-green-800">Arrive Early</p>
                                    <p class="mt-1 text-xs text-slate-600">Come 15 minutes before your confirmed schedule.</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-amber-50 p-3 border border-amber-100">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-amber-800">Requirements</p>
                                    <p class="mt-1 text-xs text-slate-600">Valid ID, prescriptions, and test results.</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-3 border border-emerald-100">
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-800">Insurance</p>
                                    <p class="mt-1 text-xs text-slate-600">Bring your insurance card and ID.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Account Card -->
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                            <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Your Account</h3>
                    </div>
                    
                    <div class="flex min-w-0 items-center gap-4 rounded-2xl bg-gradient-to-br from-green-50 to-emerald-50 p-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-lg font-bold text-white shadow-lg">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="truncate text-sm text-slate-500">{{ auth()->user()->email ?? 'user@email.com' }}</p>
                            <span class="inline-block mt-1 rounded-full bg-green-200 px-2 py-0.5 text-xs font-medium text-green-800">Verified</span>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-green-300 hover:bg-green-50 hover:text-green-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-green-300 hover:bg-green-50 hover:text-green-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            My Appointments
                        </a>
                        <a href="{{ route('messages.index') }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-green-300 hover:bg-green-50 hover:text-green-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Messages
                        </a>
                    </div>
                </div>

                <!-- Clinic Hours -->
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                            <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Clinic Hours</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-slate-700">Mon - Fri</span>
                            </div>
                            <span class="text-sm font-semibold text-green-700">8:00 AM - 5:00 PM</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-slate-700">Saturday</span>
                            </div>
                            <span class="text-sm font-semibold text-amber-600">8:00 AM - 12:00 PM</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl bg-red-50 px-4 py-3 border border-red-100">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-slate-700">Sunday</span>
                            </div>
                            <span class="text-sm font-semibold text-red-600">Closed</span>
                        </div>
                    </div>
                    <div class="mt-4 p-3 rounded-2xl bg-green-50 border border-green-100">
                        <p class="text-xs text-slate-600 flex items-center gap-2">
                            <svg class="h-4 w-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Holiday hours may vary. Please call to confirm.
                        </p>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="rounded-3xl border border-red-200 bg-gradient-to-br from-red-50 to-rose-50 p-5 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Emergency?</h3>
                    </div>
                    <p class="text-sm text-slate-600 mb-3">
                        For medical emergencies, please call emergency services immediately.
                    </p>
                    <div class="rounded-2xl bg-white p-3 border border-red-100">
                        <p class="text-lg font-bold text-red-600">911</p>
                        <p class="text-xs text-slate-500 mt-1">Emergency Hotline</p>
                    </div>
                </div>
            </div>
        </div>
        @endunless
    </div>
</div>

@unless($isApplicationsView)
@else
<style>
@media print {
    body.printing-appointment-slip * {
        visibility: hidden !important;
    }

    body.printing-appointment-slip .appointment-print-slip,
    body.printing-appointment-slip .appointment-print-slip * {
        visibility: visible !important;
    }

    body.printing-appointment-slip .appointment-print-slip {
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
    document.querySelectorAll('.appointment-slip-print').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.appointment-print-slip').forEach(slip => slip.classList.add('hidden'));
            const slip = document.getElementById(this.dataset.slipId);
            if (!slip) return;
            slip.classList.remove('hidden');
            document.body.classList.add('printing-appointment-slip');
            window.print();
            document.body.classList.remove('printing-appointment-slip');
            slip.classList.add('hidden');
        });
    });
});
</script>
@endunless

@unless($isApplicationsView)
<script>
const bookedDoctorSlots = @json($bookedDoctorSlots);
const bookedTimeSlots = @json($bookedTimeSlots);

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('clinic_location');
    const resultsBox = document.getElementById('location_results');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    let debounceTimer = null;


    function hideResults() {
        resultsBox.classList.add('hidden');
        resultsBox.innerHTML = '';
    }



    function showResults(items) {
        if (!items.length) {
            resultsBox.innerHTML = `
                <div class="px-4 py-3 text-sm text-slate-500 flex items-center gap-2">
                    <svg class="h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    No locations found. Try a different search term.
                </div>`;
            resultsBox.classList.remove('hidden');
            return;
        }

        resultsBox.innerHTML = items.map((item, index) => `
            <button type="button"
                class="block w-full border-b border-slate-100 px-4 py-3 text-left transition-colors hover:bg-green-50 ${index === 0 ? 'rounded-t-2xl' : ''} ${index === items.length - 1 ? 'rounded-b-2xl border-b-0' : ''}"
                data-label="${String(item.display_name).replace(/"/g, '&quot;')}"
                data-lat="${item.lat ?? ''}"
                data-lon="${item.lon ?? ''}">
                <div class="flex items-start gap-3">
                    <svg class="h-5 w-5 text-slate-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <span class="block text-sm font-medium text-slate-800">${item.name ?? 'Location'}</span>
                        <span class="mt-1 block text-xs text-slate-500">${item.display_name}</span>
                    </div>
                </div>
            </button>
        `).join('');

        resultsBox.classList.remove('hidden');

        resultsBox.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function () {
                input.value = this.dataset.label;
                latitudeInput.value = this.dataset.lat || '';
                longitudeInput.value = this.dataset.lon || '';
                hideResults();
            });
        });
    }

    input.addEventListener('input', function () {
        const query = this.value.trim();

        clearTimeout(debounceTimer);
        latitudeInput.value = '';
        longitudeInput.value = '';

        if (query.length < 3) {
            hideResults();
            return;
        }

        resultsBox.innerHTML = `
            <div class="px-4 py-3 text-sm text-slate-500 flex items-center gap-2">
                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Searching...
            </div>`;
        resultsBox.classList.remove('hidden');

        debounceTimer = setTimeout(async () => {
            try {
                const response = await fetch(`/api/location-search?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                if (data.error) {
                    resultsBox.innerHTML = `
                        <div class="px-4 py-3 text-sm text-red-500 flex items-center gap-2">
                            <svg class="h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Unable to load locations. Please try again.
                        </div>`;
                    resultsBox.classList.remove('hidden');
                    return;
                }

                showResults(data);
            } catch (error) {
                resultsBox.innerHTML = `
                    <div class="px-4 py-3 text-sm text-red-500 flex items-center gap-2">
                        <svg class="h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        An error occurred. Please try again.
                    </div>`;
                resultsBox.classList.remove('hidden');
            }
        }, 500);
    });

    document.addEventListener('click', function (e) {
        if (!resultsBox.contains(e.target) && e.target !== input) {
            hideResults();
        }
    });

    const dateInput = document.getElementById('date');
    const timeInput = document.getElementById('time');
    const doctorInput = document.getElementById('doctor');
    const timeSlotNotice = document.getElementById('time_slot_notice');

    function updateTimeAvailability() {
        if (!dateInput || !timeInput) return;

        let selectedSlotWasFull = false;

        Array.from(timeInput.options).forEach(option => {
            if (!option.value) return;

            const slotKey = `${dateInput.value}|${option.value}`;
            const bookedCount = bookedTimeSlots[slotKey] || 0;
            const isFull = dateInput.value && bookedCount >= 2;

            option.disabled = isFull;
            option.textContent = option.textContent.replace(' (Full)', '') + (isFull ? ' (Full)' : '');

            if (isFull && timeInput.value === option.value) {
                selectedSlotWasFull = true;
                timeInput.value = '';
            }
        });

        if (timeSlotNotice) {
            timeSlotNotice.classList.toggle('hidden', !selectedSlotWasFull);
        }
    }

    function updateDoctorAvailability() {
        if (!dateInput || !timeInput || !doctorInput) return;

        const slotKey = `${dateInput.value}|${timeInput.value}`;
        const bookedDoctors = bookedDoctorSlots[slotKey] || [];

        Array.from(doctorInput.options).forEach(option => {
            if (!option.value) return;

            const isTaken = bookedDoctors.includes(option.value);
            option.disabled = isTaken;
            option.textContent = option.textContent.replace(' (Unavailable)', '') + (isTaken ? ' (Unavailable)' : '');

            if (isTaken && doctorInput.value === option.value) {
                doctorInput.value = '';
            }
        });
    }

    dateInput && dateInput.addEventListener('change', function () {
        updateTimeAvailability();
        updateDoctorAvailability();
    });
    timeInput && timeInput.addEventListener('change', updateDoctorAvailability);
    updateTimeAvailability();
    updateDoctorAvailability();

    document.querySelectorAll('.appointment-slip-print').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.appointment-print-slip').forEach(slip => slip.classList.add('hidden'));
            const slip = document.getElementById(this.dataset.slipId);
            if (!slip) return;
            slip.classList.remove('hidden');
            document.body.classList.add('printing-appointment-slip');
            window.print();
            document.body.classList.remove('printing-appointment-slip');
            slip.classList.add('hidden');
        });
    });

    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});

// Multi-step form functionality
let currentStep = 1;
const totalSteps = 3;

function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.step').forEach(s => s.classList.add('hidden'));
    // Show current step
    document.getElementById('step' + step).classList.remove('hidden');

    // Update progress indicators
    for (let i = 1; i <= totalSteps; i++) {
        const indicator = document.getElementById('step' + i + '-indicator');
        const label = indicator.nextElementSibling;
        if (i <= step) {
            indicator.classList.remove('bg-slate-200', 'text-slate-600');
            indicator.classList.add('bg-green-700', 'text-white');
            if (i === step) {
                label.classList.remove('text-slate-500');
                label.classList.add('text-slate-800');
            } else {
                label.classList.remove('text-slate-800');
                label.classList.add('text-slate-700');
            }
        } else {
            indicator.classList.remove('bg-green-700', 'text-white');
            indicator.classList.add('bg-slate-200', 'text-slate-600');
            label.classList.remove('text-slate-700', 'text-slate-800');
            label.classList.add('text-slate-500');
        }
    }

    // Update buttons
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');

    prevBtn.classList.toggle('hidden', step === 1);
    nextBtn.classList.toggle('hidden', step === totalSteps);
    submitBtn.classList.toggle('hidden', step !== totalSteps);

    // Reset confirmation checkbox when showing step 3
    if (step === totalSteps) {
        const confirmationCheckbox = document.getElementById('confirmation-checkbox');
        if (confirmationCheckbox) {
            confirmationCheckbox.checked = false;
            updateSubmitButton();
        }
    }
}

function nextStep() {
    if (currentStep < totalSteps) {
        if (currentStep === 1) {
            // Validate step 1
            const requiredFields = ['phone', 'date', 'time', 'location'];
            let isValid = true;
            requiredFields.forEach(field => {
                const input = document.querySelector(`[name="${field}"]`);
                if (!input.value.trim()) {
                    input.classList.add('border-red-300');
                    isValid = false;
                } else {
                    input.classList.remove('border-red-300');
                }
            });

            if (!isValid) {
                alert('Please fill in all required fields.');
                return;
            }

            // Populate review step
            document.getElementById('review-name').textContent = document.querySelector('[name="name"]').value;
            document.getElementById('review-email').textContent = document.querySelector('[name="email"]').value;
            document.getElementById('review-phone').textContent = document.querySelector('[name="phone"]').value || 'Not provided';
            document.getElementById('review-date').textContent = document.querySelector('[name="date"]').value || 'Not specified';
            document.getElementById('review-time').textContent = document.querySelector('[name="time"]').value || 'Not specified';
            document.getElementById('review-service').textContent = document.querySelector('[name="location"]').value || 'Not specified';
            document.getElementById('review-doctor').textContent = document.querySelector('[name="doctor"]').value || 'Any available doctor';
            document.getElementById('review-location').textContent = document.querySelector('[name="clinic_location"]').value || 'Not specified';
            document.getElementById('review-notes').textContent = document.querySelector('[name="notes"]').value || 'No additional notes';
        }

        currentStep++;
        showStep(currentStep);
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

// Submit button toggle function
function updateSubmitButton() {
    const confirmationCheckbox = document.getElementById('confirmation-checkbox');
    const submitBtn = document.getElementById('submitBtn');

    if (confirmationCheckbox && submitBtn) {
        if (confirmationCheckbox.checked) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('bg-slate-300', 'text-slate-500', 'shadow-slate-300/20', 'cursor-not-allowed', 'hover:bg-slate-300');
            submitBtn.classList.add('bg-green-700', 'text-white', 'shadow-green-700/20', 'hover:bg-green-800', 'hover:shadow-xl', 'hover:shadow-green-700/30', 'active:scale-95');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.remove('bg-green-700', 'text-white', 'shadow-green-700/20', 'hover:bg-green-800', 'hover:shadow-xl', 'hover:shadow-green-700/30', 'active:scale-95');
            submitBtn.classList.add('bg-slate-300', 'text-slate-500', 'shadow-slate-300/20', 'cursor-not-allowed');
        }
    }
}

// Form validation function
function validateForm() {
    const confirmationCheckbox = document.getElementById('confirmation-checkbox');
    if (confirmationCheckbox && !confirmationCheckbox.checked) {
        alert('Please confirm that all information provided is accurate by checking the confirmation box.');
        return false;
    }
    return true;
}

// Add event listener for confirmation checkbox
document.addEventListener('DOMContentLoaded', function() {
    const confirmationCheckbox = document.getElementById('confirmation-checkbox');
    if (confirmationCheckbox) {
        confirmationCheckbox.addEventListener('change', updateSubmitButton);
    }
});

// Initialize
showStep(currentStep);
</script>
@endunless
@endsection

