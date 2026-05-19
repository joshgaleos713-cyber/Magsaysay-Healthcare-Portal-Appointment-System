@extends('layouts.user')

@section('content')
@php
    $prescriptions = collect($prescriptions ?? []);
    $totalPrescriptions = $prescriptions->count();
    $activePrescriptions = $prescriptions->where('status', 'Active')->count();
    $refillAvailable = $prescriptions->filter(fn ($prescription) => (bool) data_get($prescription, 'refill_available', false) && (int) data_get($prescription, 'refill_count', 0) > 0 && data_get($prescription, 'status', 'Active') !== 'Completed')->count();
    $expiringSoon = $prescriptions->where('status', 'Expiring Soon')->count();
    $completedPrescriptions = $prescriptions->where('status', 'Completed')->count();
    $takenToday = $prescriptions->filter(fn ($prescription) => data_get($prescription, 'last_taken_at') && data_get($prescription, 'last_taken_at')->isToday())->count();
    $activeMedicationPlan = $prescriptions->where('status', 'Active')->sortBy('end_date');
@endphp

<div class="min-h-screen bg-gradient-to-br from-green-50/50 via-white to-emerald-50/30">
    <div class="space-y-8 px-4 py-8 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <!-- Hero Section -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 via-green-700 to-emerald-600 px-6 py-12 text-white shadow-2xl lg:px-10">
            <!-- Decorative Elements -->
            <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-10 left-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute right-20 top-1/2 h-32 w-32 rounded-full bg-emerald-400/20 blur-2xl"></div>
            
            <!-- Pattern Overlay -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>

            <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-white/20 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider backdrop-blur-sm">
                            Patient Portal
                        </span>
                        <span class="rounded-full bg-emerald-400/30 px-3 py-1.5 text-xs font-medium backdrop-blur-sm flex items-center gap-1">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                            </svg>
                            Prescriptions
                        </span>
                    </div>
                    <h1 class="text-3xl font-bold md:text-5xl lg:text-6xl">
                        Your<br>
                        <span class="text-emerald-200">Medications</span>
                    </h1>
                    <p class="max-w-xl text-sm text-green-50/90 md:text-lg">
                        Review active medications, dosage instructions, refill eligibility, and prescription history in one secure place.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2">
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
                    <a href="{{ route('records.index') }}" 
                       class="group rounded-2xl bg-white/10 px-5 py-4 text-center backdrop-blur-sm transition-all hover:bg-white/20 hover:scale-105 hover:shadow-lg">
                        <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 group-hover:bg-white/30 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold">Records</span>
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

        <!-- Status Alert -->
        @if(session('status'))
            <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 shadow-sm animate-fade-in">
                <svg class="h-5 w-5 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm font-medium text-emerald-700">{{ session('status') }}</span>
            </div>
        @endif

        <!-- Stats Overview -->
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="group rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Prescriptions</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ $totalPrescriptions }}</h3>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3 text-emerald-600 group-hover:bg-emerald-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">All prescriptions in your account</p>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-emerald-500" style="width: 100%"></div>
                </div>
            </div>

            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-green-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Active</p>
                        <h3 class="mt-2 text-3xl font-bold text-green-700">{{ $activePrescriptions }}</h3>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-3 text-green-600 group-hover:bg-green-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Currently active medications</p>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-green-500" style="width: {{ $totalPrescriptions > 0 ? ($activePrescriptions / $totalPrescriptions) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div class="group rounded-3xl border border-green-100 bg-white p-6 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-green-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Refill Available</p>
                        <h3 class="mt-2 text-3xl font-bold text-green-700">{{ $refillAvailable }}</h3>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-3 text-green-600 group-hover:bg-green-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">Eligible for refill request</p>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-green-500" style="width: {{ $totalPrescriptions > 0 ? ($refillAvailable / $totalPrescriptions) * 100 : 0 }}%"></div>
                </div>
            </div>

            <div class="group rounded-3xl border border-amber-100 bg-white p-6 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Expiring Soon</p>
                        <h3 class="mt-2 text-3xl font-bold text-amber-700">{{ $expiringSoon }}</h3>
                    </div>
                    <div class="rounded-2xl bg-amber-50 p-3 text-amber-600 group-hover:bg-amber-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">May need renewal soon</p>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-amber-500" style="width: {{ $totalPrescriptions > 0 ? ($expiringSoon / $totalPrescriptions) * 100 : 0 }}%"></div>
                </div>
            </div>
        </section>

        @if($activeMedicationPlan->count())
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Today's Medication Plan</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $takenToday }} of {{ $activeMedicationPlan->count() }} active medication(s) marked as taken today.</p>
                    </div>
                    <a href="{{ route('messages.index') }}" class="w-fit rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-100">
                        Ask a Question
                    </a>
                </div>

                <div class="mt-5 grid gap-3 lg:grid-cols-2">
                    @foreach($activeMedicationPlan->take(4) as $plan)
                        @php
                            $wasTakenToday = $plan->last_taken_at && $plan->last_taken_at->isToday();
                        @endphp
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $plan->name }}</p>
                                    <p class="mt-1 text-sm text-slate-600">{{ $plan->dosage ?? 'As prescribed' }} / {{ $plan->frequency ?? 'Follow instructions' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $plan->quantity ?? 'Quantity not specified' }}
                                        @if($plan->end_date)
                                            / ends {{ $plan->end_date->format('M d, Y') }}
                                        @endif
                                    </p>
                                </div>
                                @if($wasTakenToday)
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Taken today</span>
                                @else
                                    <form method="POST" action="{{ route('prescriptions.taken', $plan) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">
                                            Mark Taken
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Main Content Grid -->
        <section class="grid gap-6 xl:grid-cols-3">
            <!-- Main Prescriptions List -->
            <div class="space-y-6 xl:col-span-2">
                <!-- Search and Filter Bar -->
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="relative flex-1">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input 
                                type="text" 
                                id="prescriptionSearch" 
                                placeholder="Search medications..." 
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 pl-10 pr-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100 transition-all"
                            >
                        </div>
                        <div class="flex gap-2">
                            <select id="statusFilter" class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                <option value="all">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Expiring Soon">Expiring Soon</option>
                                <option value="Completed">Completed</option>
                            </select>
                            <button id="sortByDate" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-all flex items-center gap-2">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Sort by Date
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Prescriptions List -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:shadow-lg">
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-slate-800">My Prescriptions</h2>
                            <p class="mt-1 text-sm text-slate-500">Review medicine details and request refills as needed.</p>
                        </div>
                        <button id="expandAll" class="rounded-xl bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 transition-all hover:bg-emerald-100">
                            Expand All
                        </button>
                    </div>

                    <div class="space-y-4" id="prescriptionsList">
                        @forelse($prescriptions as $index => $pres)
                            @php
                                $id = data_get($pres, 'id');
                                $name = data_get($pres, 'name', 'Prescription');
                                $status = data_get($pres, 'status', 'Active');
                                $dosage = data_get($pres, 'dosage', 'As prescribed');
                                $frequency = data_get($pres, 'frequency', 'Follow instructions');
                                $doctor = data_get($pres, 'doctor', 'Assigned Doctor');
                                $refillCount = (int) data_get($pres, 'refill_count', 0);
                                $refillStatus = data_get($pres, 'refill_status', 'None');
                                $refillAvailableFlag = (bool) data_get($pres, 'refill_available', false)
                                    && $refillCount > 0
                                    && $status !== 'Completed'
                                    && $refillStatus !== 'Pending';
                                $instructions = data_get($pres, 'instructions', 'Take exactly as directed by your physician.');
                                $issuedDate = data_get($pres, 'issued_date') ?? (data_get($pres, 'created_at') && data_get($pres, 'created_at') instanceof \Carbon\Carbon ? data_get($pres, 'created_at')->format('Y-m-d') : '');
                                $quantity = data_get($pres, 'quantity', 'Not specified');
                                $startDate = data_get($pres, 'start_date') instanceof \Carbon\Carbon ? data_get($pres, 'start_date')->format('Y-m-d') : null;
                                $endDate = data_get($pres, 'end_date') instanceof \Carbon\Carbon ? data_get($pres, 'end_date')->format('Y-m-d') : null;
                                $pharmacyNotes = data_get($pres, 'pharmacy_notes');
                                $patientNotes = data_get($pres, 'patient_notes');
                                $lastTaken = data_get($pres, 'last_taken_at') instanceof \Carbon\Carbon ? data_get($pres, 'last_taken_at')->format('M d, Y g:i A') : null;
                                $takenCount = (int) data_get($pres, 'taken_count', 0);
                            @endphp

                            <div class="prescription-card group rounded-3xl border border-slate-200 bg-gradient-to-br from-white to-slate-50/50 transition-all hover:shadow-lg hover:border-emerald-200" data-status="{{ $status }}">
                                <div class="p-6">
                                    <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                                        <div class="min-w-0 flex-1">
                                            <!-- Header -->
                                            <div class="flex flex-wrap items-center gap-3 mb-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-lg font-bold text-slate-800 prescription-name">{{ $name }}</h3>
                                                </div>

                                                <div class="flex flex-wrap gap-2">
                                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                                        {{ $status === 'Active'
                                                            ? 'bg-green-100 text-green-700 border border-green-200'
                                                            : ($status === 'Expiring Soon'
                                                                ? 'bg-amber-100 text-amber-700 border border-amber-200'
                                                                : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                                                        {{ $status }}
                                                    </span>

                                                    @if($refillAvailableFlag)
                                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700 border border-green-200">
                                                            <svg class="inline-block h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                            </svg>
                                                            Refill Available
                                                        </span>
                                                    @endif

                                                    @if($status === 'Expiring Soon')
                                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700 border border-red-200 flex items-center gap-1">
                                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                            </svg>
                                                            Renewal Needed
                                                        </span>
                                                    @endif
                                                    @if($refillStatus === 'Pending')
                                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700 border border-amber-200">
                                                            Refill Pending
                                                        </span>
                                                    @elseif($refillStatus === 'Approved')
                                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
                                                            Refill Approved
                                                        </span>
                                                    @elseif($refillStatus === 'Declined')
                                                        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700 border border-rose-200">
                                                            Refill Declined
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Details Grid -->
                                            <div class="prescription-details {{ $index === 0 ? '' : 'hidden' }}">
                                                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Prescription ID</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">RX-{{ str_pad((string) $id, 4, '0', STR_PAD_LEFT) }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Dosage</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $dosage }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Frequency</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $frequency }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Doctor</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $doctor }}</p>
                                                    </div>
                                                </div>

                                                <div class="mt-3 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Issued Date</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $issuedDate ?? 'N/A' }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Quantity / Supply</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $quantity }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Treatment Dates</p>
                                                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $startDate ?? 'No start' }} - {{ $endDate ?? 'No end' }}</p>
                                                    </div>

                                                    <div class="rounded-2xl bg-slate-50 px-4 py-3 border border-slate-100">
                                                        <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Refills Remaining</p>
                                                        <div class="flex items-center gap-2 mt-1">
                                                            <span class="text-sm font-semibold text-slate-800">{{ $refillCount }}</span>
                                                            @if($refillCount <= 1 && $refillCount > 0)
                                                                <span class="text-xs text-amber-600 font-medium">Last refill</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                                    <div class="rounded-2xl bg-emerald-50 px-4 py-3 border border-emerald-100">
                                                        <p class="text-xs uppercase tracking-wide text-emerald-700 font-medium">Medication Tracking</p>
                                                        <p class="mt-1 text-sm text-slate-700">Taken {{ $takenCount }} time(s){{ $lastTaken ? ', last '.$lastTaken : '' }}.</p>
                                                    </div>

                                                    @if($patientNotes)
                                                        <div class="rounded-2xl bg-sky-50 px-4 py-3 border border-sky-100">
                                                            <p class="text-xs uppercase tracking-wide text-sky-700 font-medium">Patient Notes</p>
                                                            <p class="mt-1 text-sm text-slate-700">{{ $patientNotes }}</p>
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="mt-3 rounded-2xl bg-amber-50 px-4 py-3 border border-amber-100">
                                                    <p class="text-xs uppercase tracking-wide text-amber-700 font-medium flex items-center gap-2">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        Important Instructions
                                                    </p>
                                                    <p class="mt-1 text-sm text-slate-700 leading-relaxed">{{ $instructions }}</p>
                                                </div>

                                                @if($pharmacyNotes)
                                                    <div class="mt-3 rounded-2xl bg-indigo-50 px-4 py-3 border border-indigo-100">
                                                        <p class="text-xs uppercase tracking-wide text-indigo-700 font-medium">Pharmacy Notes</p>
                                                        <p class="mt-1 text-sm text-slate-700 leading-relaxed">{{ $pharmacyNotes }}</p>
                                                    </div>
                                                @endif

                                                @if(!empty($pres['warnings']))
                                                    <div class="mt-3 rounded-2xl bg-red-50 px-4 py-3 border border-red-100">
                                                        <p class="text-xs uppercase tracking-wide text-red-700 font-medium flex items-center gap-2">
                                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                            </svg>
                                                            Warnings
                                                        </p>
                                                        <p class="mt-1 text-sm text-red-700">{{ $pres['warnings'] }}</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Toggle Details Button -->
                                            <button type="button" class="toggle-details mt-4 text-sm font-medium text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                                                <span class="toggle-text">{{ $index === 0 ? 'Hide Details' : 'Show Details' }}</span>
                                                <svg class="toggle-icon h-4 w-4 transition-transform {{ $index === 0 ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex flex-wrap gap-2 lg:w-56 lg:flex-col">
                                            <button
                                                type="button"
                                                class="open-prescription-modal flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:bg-slate-100 hover:border-slate-400 flex items-center justify-center gap-2"
                                                data-id="RX-{{ str_pad((string) $id, 4, '0', STR_PAD_LEFT) }}"
                                                data-name="{{ $name }}"
                                                data-status="{{ $status }}"
                                                data-dosage="{{ $dosage }}"
                                                data-frequency="{{ $frequency }}"
                                                data-doctor="{{ $doctor }}"
                                                data-issued="{{ $issuedDate ?? 'N/A' }}"
                                                data-refills="{{ $refillCount }}"
                                                data-instructions="{{ $instructions }}"
                                                data-quantity="{{ $quantity }}"
                                                data-dates="{{ ($startDate ?? 'No start').' - '.($endDate ?? 'No end') }}"
                                                data-tracking="Taken {{ $takenCount }} time(s){{ $lastTaken ? ', last '.$lastTaken : '' }}"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                View Details
                                            </button>

                                            @if($refillStatus === 'Pending')
                                                <button
                                                    type="button"
                                                    class="flex-1 rounded-2xl bg-amber-100 px-4 py-3 text-sm font-semibold text-amber-700 cursor-not-allowed flex items-center justify-center gap-2"
                                                    disabled
                                                >
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    Refill Pending
                                                </button>
                                            @elseif($refillAvailableFlag)
                                                <button
                                                    type="button"
                                                    class="open-refill-modal flex-1 rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition-all hover:bg-emerald-700 hover:shadow-xl hover:shadow-emerald-600/30 active:scale-95 flex items-center justify-center gap-2"
                                                    data-id="{{ $id }}"
                                                    data-name="{{ $name }}"
                                                >
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                    Request Refill
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    class="flex-1 rounded-2xl bg-slate-200 px-4 py-3 text-sm font-semibold text-slate-500 cursor-not-allowed flex items-center justify-center gap-2"
                                                    disabled
                                                >
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                    </svg>
                                                    Refill Unavailable
                                                </button>
                                            @endif
                                            @if($status !== 'Completed')
                                                <form method="POST" action="{{ route('prescriptions.taken', $pres) }}" class="flex-1">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="w-full rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 transition-all hover:bg-emerald-100 flex items-center justify-center gap-2"
                                                    >
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Mark Taken
                                                    </button>
                                                </form>
                                            @endif
                                            <button
                                                type="button"
                                                class="print-prescription flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:bg-slate-100 flex items-center justify-center gap-2"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12 0h12v4H8v-4z"/>
                                                </svg>
                                                Print
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-gradient-to-br from-slate-50 to-gray-50 px-6 py-16 text-center">
                                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-2xl bg-emerald-100">
                                    <svg class="h-10 w-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-700">No prescriptions found</h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Your active prescriptions will appear here once available from your healthcare provider.
                                </p>
                                <a href="{{ route('messages.index') }}" 
                                   class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-700/20 transition-all hover:bg-emerald-800">
                                    Contact Doctor
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Medication Safety Tips -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                            <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Medication Safety</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100">
                            <p class="text-sm font-semibold text-emerald-800">Follow Prescribed Dosage</p>
                            <p class="mt-1 text-xs text-slate-600">Only take medication according to the prescription details provided by your doctor.</p>
                        </div>
                        <div class="rounded-2xl bg-green-50 p-4 border border-green-100">
                            <p class="text-sm font-semibold text-green-800">Check Refill Status</p>
                            <p class="mt-1 text-xs text-slate-600">Some medications require approval before a refill request can be processed.</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 p-4 border border-amber-100">
                            <p class="text-sm font-semibold text-amber-800">Consult Before Changes</p>
                            <p class="mt-1 text-xs text-slate-600">Do not stop or change medication without consulting your healthcare provider.</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100">
                            <p class="text-sm font-semibold text-emerald-800">Store Properly</p>
                            <p class="mt-1 text-xs text-slate-600">Keep medications in a cool, dry place away from direct sunlight and out of reach of children.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100">
                            <svg class="h-5 w-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Quick Actions</h3>
                    </div>
                    <div class="grid gap-2">
                        <a href="{{ route('appointments.index') }}" 
                           class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            View Appointments
                        </a>
                        <a href="{{ route('records.index') }}" 
                           class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Open Records
                        </a>
                        <a href="{{ route('messages.index') }}" 
                           class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                            </svg>
                            Contact Doctor
                        </a>
                        <a href="{{ route('profile.edit') }}" 
                           class="flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition-all hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Update Profile
                        </a>
                    </div>
                </div>

                <!-- Pharmacy Information -->
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition-all hover:shadow-md">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-100">
                            <svg class="h-5 w-5 text-rose-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Pharmacy Info</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                            <p class="text-sm font-semibold text-slate-800">Main Pharmacy</p>
                            <p class="mt-1 text-xs text-slate-500">123 Healthcare St.</p>
                            <p class="text-xs text-slate-500">Mon-Fri: 8AM - 6PM</p>
                            <p class="text-xs text-slate-500">Sat: 8AM - 12PM</p>
                        </div>
                        <div class="rounded-2xl bg-green-50 p-3 border border-green-100">
                            <p class="text-xs text-slate-600 flex items-center gap-2">
                                <svg class="h-4 w-4 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Allow 24-48 hours for refill processing
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Enhanced Details Modal -->
<div id="prescriptionDetailsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-3xl rounded-3xl bg-white shadow-2xl overflow-hidden animate-scale-in">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Prescription Details</h3>
                        <p class="text-sm text-emerald-100">Complete medication information</p>
                    </div>
                </div>
                <button id="closePrescriptionModal" class="rounded-xl bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20 transition-all flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Close
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Prescription ID</p>
                    <p id="modalPrescriptionId" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Status</p>
                    <p id="modalPrescriptionStatus" class="mt-1"></p>
                </div>

                <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100 sm:col-span-2">
                    <p class="text-xs uppercase tracking-wide text-emerald-600 font-medium">Medication Name</p>
                    <p id="modalPrescriptionName" class="mt-1 text-lg font-bold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Dosage</p>
                    <p id="modalPrescriptionDosage" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Frequency</p>
                    <p id="modalPrescriptionFrequency" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Doctor</p>
                    <p id="modalPrescriptionDoctor" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Issued Date</p>
                    <p id="modalPrescriptionIssued" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Refills Remaining</p>
                    <p id="modalPrescriptionRefills" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Quantity / Supply</p>
                    <p id="modalPrescriptionQuantity" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                    <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Treatment Dates</p>
                    <p id="modalPrescriptionDates" class="mt-1 text-sm font-semibold text-slate-800"></p>
                </div>

                <div class="rounded-2xl bg-emerald-50 p-4 border border-emerald-100 sm:col-span-2">
                    <p class="text-xs uppercase tracking-wide text-emerald-700 font-medium">Medication Tracking</p>
                    <p id="modalPrescriptionTracking" class="mt-1 text-sm text-slate-700"></p>
                </div>

                <div class="rounded-2xl bg-amber-50 p-4 border border-amber-100 sm:col-span-2">
                    <p class="text-xs uppercase tracking-wide text-amber-700 font-medium flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Important Instructions
                    </p>
                    <p id="modalPrescriptionInstructions" class="mt-1 text-sm text-slate-700 leading-relaxed"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Refill Modal -->
<div id="refillModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
    <div class="w-full max-w-lg rounded-3xl bg-white shadow-2xl overflow-hidden animate-scale-in">
        <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-6 py-8 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white/20 mb-4">
                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-white">Request Refill</h3>
            <p class="mt-2 text-sm text-emerald-100">
                You are about to request a refill for:
            </p>
            <p id="refillPrescriptionName" class="mt-2 text-lg font-bold text-white"></p>
        </div>

        <div class="p-6">
            <div class="rounded-2xl bg-green-50 p-4 border border-green-100 mb-4">
                <div class="flex items-start gap-3">
                    <svg class="h-5 w-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-green-800">Processing Time</p>
                        <p class="mt-1 text-xs text-slate-600">Refill requests are typically processed within 24-48 hours. You will be notified once approved.</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button
                    type="button"
                    id="cancelRefillBtn"
                    class="flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-all"
                >
                    Cancel
                </button>

                <form method="POST" action="{{ route('prescriptions.refill') }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="id" id="refillPrescriptionId">
                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition-all hover:bg-emerald-700 hover:shadow-xl hover:shadow-emerald-600/30 active:scale-95 flex items-center justify-center gap-2"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Confirm Refill Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes scale-in {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.animate-scale-in {
    animation: scale-in 0.2s ease-out;
}

@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}

@media print {
    body.printing-prescription * {
        visibility: hidden !important;
    }

    body.printing-prescription .prescription-card,
    body.printing-prescription .prescription-card * {
        visibility: visible !important;
    }

    body.printing-prescription .prescription-card {
        display: block !important;
        position: absolute;
        inset: 0 auto auto 0;
        width: 100%;
        background: white !important;
        border: 1px solid #cbd5e1 !important;
        padding: 24px !important;
        box-shadow: none !important;
    }

    body.printing-prescription .print-prescription,
    body.printing-prescription form,
    body.printing-prescription .open-refill-modal,
    body.printing-prescription .open-prescription-modal {
        display: none !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const detailsModal = document.getElementById('prescriptionDetailsModal');
    const closePrescriptionModal = document.getElementById('closePrescriptionModal');
    const refillModal = document.getElementById('refillModal');
    const cancelRefillBtn = document.getElementById('cancelRefillBtn');
    const refillPrescriptionId = document.getElementById('refillPrescriptionId');
    const refillPrescriptionName = document.getElementById('refillPrescriptionName');
    
    // Search and filter functionality
    const searchInput = document.getElementById('prescriptionSearch');
    const statusFilter = document.getElementById('statusFilter');
    const sortByDate = document.getElementById('sortByDate');
    const prescriptionsList = document.getElementById('prescriptionsList');

    function openModal(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    // Toggle details
    document.querySelectorAll('.toggle-details').forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.prescription-card');
            const details = card.querySelector('.prescription-details');
            const toggleText = this.querySelector('.toggle-text');
            const toggleIcon = this.querySelector('.toggle-icon');
            
            details.classList.toggle('hidden');
            if (details.classList.contains('hidden')) {
                toggleText.textContent = 'Show Details';
                toggleIcon.style.transform = 'rotate(0deg)';
            } else {
                toggleText.textContent = 'Hide Details';
                toggleIcon.style.transform = 'rotate(180deg)';
            }
        });
    });

    // Expand all
    document.getElementById('expandAll').addEventListener('click', function () {
        const allDetails = document.querySelectorAll('.prescription-details');
        const allToggleTexts = document.querySelectorAll('.toggle-text');
        const allToggleIcons = document.querySelectorAll('.toggle-icon');
        const isExpanding = this.textContent.trim() === 'Expand All';
        
        allDetails.forEach(detail => {
            if (isExpanding) {
                detail.classList.remove('hidden');
            } else {
                detail.classList.add('hidden');
            }
        });
        
        allToggleTexts.forEach(text => {
            text.textContent = isExpanding ? 'Hide Details' : 'Show Details';
        });
        
        allToggleIcons.forEach(icon => {
            icon.style.transform = isExpanding ? 'rotate(180deg)' : 'rotate(0deg)';
        });
        
        this.textContent = isExpanding ? 'Collapse All' : 'Expand All';
    });

    // Search functionality
    searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        document.querySelectorAll('.prescription-card').forEach(card => {
            const name = card.querySelector('.prescription-name').textContent.toLowerCase();
            if (name.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Status filter
    statusFilter.addEventListener('change', function () {
        const status = this.value;
        document.querySelectorAll('.prescription-card').forEach(card => {
            if (status === 'all' || card.dataset.status === status) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // View details modal
    document.querySelectorAll('.open-prescription-modal').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('modalPrescriptionId').textContent = this.dataset.id || '';
            
            const statusEl = document.getElementById('modalPrescriptionStatus');
            const status = this.dataset.status || 'Active';
            const statusClass = status === 'Active' 
                ? 'inline-flex rounded-full bg-green-100 text-green-700 border border-green-200 px-3 py-1 text-xs font-semibold'
                : status === 'Expiring Soon'
                ? 'inline-flex rounded-full bg-amber-100 text-amber-700 border border-amber-200 px-3 py-1 text-xs font-semibold'
                : 'inline-flex rounded-full bg-slate-100 text-slate-700 border border-slate-200 px-3 py-1 text-xs font-semibold';
            statusEl.innerHTML = `<span class="${statusClass}">${status}</span>`;
            
            document.getElementById('modalPrescriptionName').textContent = this.dataset.name || '';
            document.getElementById('modalPrescriptionDosage').textContent = this.dataset.dosage || '';
            document.getElementById('modalPrescriptionFrequency').textContent = this.dataset.frequency || '';
            document.getElementById('modalPrescriptionDoctor').textContent = this.dataset.doctor || '';
            document.getElementById('modalPrescriptionIssued').textContent = this.dataset.issued || '';
            document.getElementById('modalPrescriptionRefills').textContent = this.dataset.refills || '0';
            document.getElementById('modalPrescriptionQuantity').textContent = this.dataset.quantity || 'Not specified';
            document.getElementById('modalPrescriptionDates').textContent = this.dataset.dates || 'Not specified';
            document.getElementById('modalPrescriptionTracking').textContent = this.dataset.tracking || 'No doses marked yet';
            document.getElementById('modalPrescriptionInstructions').textContent = this.dataset.instructions || '';
            openModal(detailsModal);
        });
    });

    document.querySelectorAll('.print-prescription').forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.prescription-card');
            const details = card.querySelector('.prescription-details');
            const wasHidden = details.classList.contains('hidden');
            details.classList.remove('hidden');
            document.body.classList.add('printing-prescription');
            window.print();
            document.body.classList.remove('printing-prescription');
            if (wasHidden) {
                details.classList.add('hidden');
            }
        });
    });

    // Refill modal
    document.querySelectorAll('.open-refill-modal').forEach(button => {
        button.addEventListener('click', function () {
            refillPrescriptionId.value = this.dataset.id || '';
            refillPrescriptionName.textContent = this.dataset.name || '';
            openModal(refillModal);
        });
    });

    // Close buttons
    closePrescriptionModal.addEventListener('click', () => closeModal(detailsModal));
    cancelRefillBtn.addEventListener('click', () => closeModal(refillModal));

    // Close on backdrop click
    [detailsModal, refillModal].forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal(modal);
            }
        });
    });

    // Close on escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal(detailsModal);
            closeModal(refillModal);
        }
    });
});
</script>
@endsection
