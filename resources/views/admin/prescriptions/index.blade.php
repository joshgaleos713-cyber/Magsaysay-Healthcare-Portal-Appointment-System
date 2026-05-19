@extends('layouts.admin.admin')

@section('content')
@php
    $patients = $patients ?? collect();
    $staffMembers = $staffMembers ?? collect();
    $statusOptions = ['Active', 'Expiring Soon', 'Completed'];
    $refillStatusOptions = ['None', 'Pending', 'Approved', 'Declined'];

    $commonMedicines = [
        ['name' => 'Paracetamol', 'type' => 'Analgesic / Antipyretic', 'brands' => 'Biogesic, Tempra, Calpol'],
        ['name' => 'Ibuprofen', 'type' => 'NSAID / Pain reliever', 'brands' => 'Advil, Midol, Medicol'],
        ['name' => 'Mefenamic Acid', 'type' => 'NSAID / Pain reliever', 'brands' => 'Ponstan, Dolfenal'],
        ['name' => 'Naproxen', 'type' => 'NSAID / Pain reliever', 'brands' => 'Flanax, Skelan'],
        ['name' => 'Aspirin', 'type' => 'Antiplatelet / Pain reliever', 'brands' => 'Bayer Aspirin'],
        ['name' => 'Celecoxib', 'type' => 'NSAID', 'brands' => 'Celebrex'],
        ['name' => 'Diclofenac', 'type' => 'NSAID', 'brands' => 'Voltaren, Cataflam'],
        ['name' => 'Tramadol', 'type' => 'Analgesic', 'brands' => 'Ultram, Tramal'],
        ['name' => 'Lidocaine', 'type' => 'Local anesthetic', 'brands' => 'Xylocaine'],
        ['name' => 'Amoxicillin', 'type' => 'Antibiotic', 'brands' => 'Amoxil, Hibiotic'],
        ['name' => 'Co-amoxiclav', 'type' => 'Antibiotic', 'brands' => 'Augmentin, Curam'],
        ['name' => 'Cefalexin', 'type' => 'Antibiotic', 'brands' => 'Keflex'],
        ['name' => 'Ciprofloxacin', 'type' => 'Antibiotic', 'brands' => 'Cipro'],
        ['name' => 'Metformin', 'type' => 'Antidiabetic', 'brands' => 'Glucophage'],
        ['name' => 'Amlodipine', 'type' => 'Antihypertensive', 'brands' => 'Norvasc'],
        ['name' => 'Omeprazole', 'type' => 'Proton pump inhibitor', 'brands' => 'Losec'],
        ['name' => 'Simvastatin', 'type' => 'Lipid-lowering', 'brands' => 'Zocor'],
        ['name' => 'Warfarin', 'type' => 'Anticoagulant', 'brands' => 'Coumadin'],
        ['name' => 'Ferrous Sulfate', 'type' => 'Iron supplement', 'brands' => 'Iberet, Sangobion'],
        ['name' => 'Folic Acid', 'type' => 'Vitamin supplement', 'brands' => 'Folvite'],
    ];

    $commonDosages = [
        '125mg', '250mg', '500mg', '625mg', '1g', '5mg', '10mg', '20mg', '40mg', '50mg', '100mg', '200mg', '400mg', '800mg',
        '125mg/5ml', '250mg/5ml', '100mg/1ml', '10mg/1ml',
        '500mg IV', '1g IV', '40mg IV',
        '1% cream', '2% cream', '5% cream',
        '100mcg/dose', '200mcg/dose',
        '0.3% solution', '0.5% solution',
        '25mcg/hr patch', '50mcg/hr patch',
        '15ml', '30ml', '500mg + 125mg', 'One tablet', 'One capsule', '5ml', '10ml', 'As directed by physician',
    ];

    $commonFrequencies = [
        'Once daily (OD)', 'Twice daily (BID)', 'Three times daily (TID)', 'Four times daily (QID)',
        'Every 4 hours', 'Every 6 hours', 'Every 8 hours', 'Every 12 hours',
        'Once a week', 'As needed (PRN)', 'Before meals', 'After meals',
        'At bedtime (HS)', 'Every morning', 'Every evening'
    ];

    $prescriptionTemplates = [
        [
            'name' => 'Paracetamol 500mg',
            'medication' => 'Paracetamol',
            'dosage' => '500mg',
            'frequency' => 'Every 6 hours',
            'instructions' => 'Take with food. Do not exceed 4g per day.',
            'medications' => 'Paracetamol 500mg tablets'
        ],
        [
            'name' => 'Amoxicillin 500mg',
            'medication' => 'Amoxicillin',
            'dosage' => '500mg',
            'frequency' => 'Three times daily (TID)',
            'instructions' => 'Take for full course. Take with food if stomach upset occurs.',
            'medications' => 'Amoxicillin 500mg capsules'
        ],
        [
            'name' => 'Ibuprofen 400mg',
            'medication' => 'Ibuprofen',
            'dosage' => '400mg',
            'frequency' => 'Three times daily (TID)',
            'instructions' => 'Take with food. Do not exceed recommended dose.',
            'medications' => 'Ibuprofen 400mg tablets'
        ],
        [
            'name' => 'Cough Syrup',
            'medication' => 'Dextromethorphan + Guaifenesin',
            'dosage' => '10ml',
            'frequency' => 'Every 6 hours',
            'instructions' => 'Shake well before use. Measure with provided cup.',
            'medications' => 'Cough syrup (Dextromethorphan 15mg + Guaifenesin 100mg per 5ml)'
        ],
        [
            'name' => 'Vitamin C',
            'medication' => 'Ascorbic Acid',
            'dosage' => '500mg',
            'frequency' => 'Once daily (OD)',
            'instructions' => 'Take with meals for better absorption.',
            'medications' => 'Vitamin C 500mg tablets'
        ]
    ];
@endphp

<div class="space-y-8">
    <!-- Header Section -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-green-800 via-green-700 to-emerald-600 px-6 py-8 text-white shadow-xl">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-10 left-0 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-green-100">Medication Management</p>
                <h1 class="mt-2 text-3xl font-bold">Prescription Center</h1>
                <p class="mt-2 max-w-2xl text-sm text-green-50">
                    Issue prescriptions, manage medication details, track refill requests, and monitor patient medication compliance.
                </p>
            </div>
            <div class="flex gap-3">
                <button onclick="showBulkForm()" class="w-fit rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    Bulk Issue
                </button>
                <a href="{{ route('admin.prescriptions.export', request()->query()) }}" class="w-fit rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    Export CSV
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="w-fit rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    View Notifications
                </a>
            </div>
        </div>
    </section>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <div>
                    <p class="text-sm font-semibold text-rose-800">Please fix the following errors:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Prescriptions</p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ $stats['total'] ?? 0 }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-6 w-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-amber-100 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Pending Refills</p>
                    <h3 class="mt-2 text-3xl font-bold text-amber-700">{{ $stats['pending_refills'] ?? 0 }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100">
                    <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Active Prescriptions</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-700">{{ $stats['active'] ?? 0 }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-16 0 9 9 0 0116 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-purple-100 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Expiring Soon</p>
                    <h3 class="mt-2 text-3xl font-bold text-purple-700">{{ $stats['expiring_soon'] ?? 0 }}</h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-100">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Prescription Templates -->
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Quick Templates</h2>
                <p class="mt-1 text-sm text-slate-500">Use pre-configured prescription templates for common medications.</p>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Quick Setup
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            @foreach($prescriptionTemplates as $template)
                <button
                    type="button"
                    onclick="loadTemplate({{ json_encode($template) }})"
                    class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-green-300 hover:shadow-md"
                >
                    <div class="flex items-start justify-between">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-slate-800 group-hover:text-green-700">{{ $template['name'] }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $template['dosage'] }} • {{ $template['frequency'] }}</p>
                        </div>
                        <svg class="h-5 w-5 text-slate-400 group-hover:text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Quick Issue Prescription Form -->
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Quick Issue Prescription</h2>
                <p class="mt-1 text-sm text-slate-500">Create and issue a prescription that will appear in the patient's portal immediately.</p>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Quick Action
            </div>
        </div>

        @if($patients->isEmpty())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-6 py-4">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-5 w-5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-amber-800">No Patient Accounts Available</p>
                        <p class="mt-1 text-sm text-amber-700">Create patient accounts before issuing prescriptions. Patients need to register through the patient portal first.</p>
                    </div>
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('admin.prescriptions.store') }}" class="space-y-6">
                @csrf

                <!-- Patient Selection -->
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            <svg class="mr-2 inline h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Select Patient
                        </label>
                        <select name="user_id" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                            <option value="">Choose a patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ (string) old('user_id') === (string) $patient->id ? 'selected' : '' }}>
                                    {{ $patient->name }} - {{ $patient->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            <svg class="mr-2 inline h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Prescribing Doctor
                        </label>
                        <select name="doctor" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                            <option value="">Select doctor...</option>
                            <option value="Dr. Jhon Christoper Potestas" {{ old('doctor') === 'Dr. Jhon Christoper Potestas' ? 'selected' : '' }}>
                                Dr. Jhon Christoper Potestas - General Medical Officer
                            </option>
                            <option value="Dr. Ker Jubahib" {{ old('doctor') === 'Dr. Ker Jubahib' ? 'selected' : '' }}>
                                Dr. Ker Jubahib - Maternal & Child Health Physician
                            </option>
                            <option value="Dr. Van April Constantino" {{ old('doctor') === 'Dr. Van April Constantino' ? 'selected' : '' }}>
                                Dr. Van April Constantino - Public Health & Disease Prevention Physician
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Medication Details -->
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="mb-4 text-lg font-semibold text-slate-800">Medication Details</h3>
                    <div class="grid gap-4 md:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Medication Name</label>
                            <input
                                list="commonMedicineList"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Search medicine..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Dosage</label>
                            <input
                                list="dosageList"
                                name="dosage"
                                value="{{ old('dosage') }}"
                                placeholder="e.g., 500mg, 5ml"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Frequency</label>
                            <input
                                list="frequencyList"
                                name="frequency"
                                value="{{ old('frequency') }}"
                                placeholder="e.g., Twice daily"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Quantity / Supply</label>
                            <input
                                name="quantity"
                                value="{{ old('quantity') }}"
                                placeholder="e.g., 20 tablets, 7 days"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                            >
                        </div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Start Date</label>
                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">End Date</label>
                        <input
                            type="date"
                            name="end_date"
                            value="{{ old('end_date') }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Instructions</label>
                        <textarea
                            name="instructions"
                            rows="3"
                            placeholder="Usage instructions, precautions, warnings..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >{{ old('instructions') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Additional Notes</label>
                        <textarea
                            name="medications"
                            rows="3"
                            placeholder="Medication combinations, pharmacy notes..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >{{ old('medications') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Pharmacy Notes</label>
                        <textarea
                            name="pharmacy_notes"
                            rows="3"
                            placeholder="Dispensing instructions, substitution notes, pickup guidance..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >{{ old('pharmacy_notes') }}</textarea>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Patient Notes</label>
                        <textarea
                            name="patient_notes"
                            rows="3"
                            placeholder="Patient-facing reminders or follow-up notes..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >{{ old('patient_notes') }}</textarea>
                    </div>
                </div>

                <!-- Settings -->
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                            @foreach($statusOptions as $status)
                                <option value="{{ $status }}" {{ old('status', 'Active') === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Refill Count</label>
                        <input
                            type="number"
                            min="0"
                            max="24"
                            name="refill_count"
                            value="{{ old('refill_count', 0) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                        >
                    </div>

                    <div class="flex items-end">
                        <label class="flex w-full cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 transition hover:bg-slate-100">
                            <input
                                type="checkbox"
                                name="refill_available"
                                value="1"
                                {{ old('refill_available') ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                            >
                            <span class="text-sm font-medium text-slate-700">Allow Refills</span>
                        </label>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex justify-end border-t border-slate-200 pt-6">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-8 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-green-700 hover:shadow-xl">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-16 0 9 9 0 0116 0z" />
                        </svg>
                        Issue Prescription
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-800">Quick Actions</h2>
            <p class="mt-1 text-sm text-slate-500">Common prescription management tasks.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <button onclick="showBulkForm()" class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-green-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 group-hover:bg-green-200">
                        <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">Bulk Issue</h3>
                        <p class="text-sm text-slate-500">Multiple patients</p>
                    </div>
                </div>
            </button>

            <a href="#prescription-templates" class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-green-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 group-hover:bg-blue-200">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">Templates</h3>
                        <p class="text-sm text-slate-500">Use presets</p>
                    </div>
                </div>
            </a>

            <a href="?status=Expiring+Soon" class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-amber-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 group-hover:bg-amber-200">
                        <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">Expiring Soon</h3>
                        <p class="text-sm text-slate-500">Review urgent</p>
                    </div>
                </div>
            </a>

            <a href="?refill_status=Pending" class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-purple-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100 group-hover:bg-purple-200">
                        <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">Refill Requests</h3>
                        <p class="text-sm text-slate-500">Pending approvals</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.prescriptions.index') }}" class="space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Filter Prescriptions</h3>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-green-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Apply Filters
                    </button>
                    <a href="{{ route('admin.prescriptions.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Search</label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Patient, medication, doctor..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Status</option>
                        @foreach($statusOptions as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Refill Status</label>
                    <select name="refill_status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Refill Status</option>
                        @foreach($refillStatusOptions as $status)
                            <option value="{{ $status }}" {{ request('refill_status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Assigned Staff</label>
                    <select name="staff_id" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                        <option value="">All Staff</option>
                        @foreach($staffMembers as $staff)
                            <option value="{{ $staff->id }}" {{ request('staff_id') === (string)$staff->id ? 'selected' : '' }}>
                                {{ $staff->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Recent Prescriptions -->
    @if($prescriptions->count() > 0)
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Recent Prescriptions</h2>
                <p class="mt-1 text-sm text-slate-500">Quick access to recently issued prescriptions for re-use.</p>
            </div>
            <div class="flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Last 10
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($prescriptions->take(6) as $prescription)
                <button
                    type="button"
                    onclick="reusePrescription({{ $prescription->id }})"
                    class="group rounded-xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-green-300 hover:shadow-md"
                >
                    <div class="flex items-start justify-between">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold text-slate-800 group-hover:text-green-700">{{ $prescription->name }}</h3>
                            <p class="mt-1 text-xs text-slate-500">{{ $prescription->user?->name ?? 'Patient' }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $prescription->dosage }} • {{ $prescription->frequency }}</p>
                        </div>
                        <svg class="h-5 w-5 text-slate-400 group-hover:text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </button>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            <a href="#full-list" class="text-sm font-medium text-green-600 hover:text-green-700">View all prescriptions →</a>
        </div>
    </div>
    @endif

    <!-- Prescriptions List -->
    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <h2 class="text-xl font-bold text-slate-800">Prescription Records</h2>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.prescriptions.export', request()->query()) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Export CSV
                    </a>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-600">
                        {{ $prescriptions->total() }} total
                    </span>
                </div>
            </div>
            <p class="mt-1 text-sm text-slate-500">Manage issued prescriptions and refill requests.</p>
        </div>

        @if($prescriptions->count())
            <form method="POST" action="{{ route('admin.prescriptions.bulk-action') }}" id="prescriptionBulkActionForm" class="hidden">@csrf</form>
                <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3 text-sm text-slate-600">
                        <input type="checkbox" id="selectAllPrescriptions" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                        <label for="selectAllPrescriptions" class="font-semibold">Select visible records</label>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select name="action" form="prescriptionBulkActionForm" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                            <option value="approve_refill">Approve selected refills</option>
                            <option value="delete">Delete selected</option>
                        </select>
                        <button type="submit" form="prescriptionBulkActionForm" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900" onclick="return confirm('Apply this action to selected prescriptions?');">
                            Apply
                        </button>
                    </div>
                </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Select</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Patient</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Medication</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Doctor / Staff</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Refill</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($prescriptions as $prescription)
                            @php
                                $rxStatus = $prescription->status ?? 'Active';
                                $refillStatus = $prescription->refill_status ?? 'None';
                                $refillAvailable = (bool) ($prescription->refill_available ?? false);
                                $statusClass = match($rxStatus) {
                                    'Completed' => 'bg-slate-100 text-slate-700',
                                    'Expiring Soon' => 'bg-amber-100 text-amber-700',
                                    default => 'bg-emerald-100 text-emerald-700',
                                };
                                $refillClass = match($refillStatus) {
                                    'Pending' => 'bg-amber-100 text-amber-700',
                                    'Approved' => 'bg-emerald-100 text-emerald-700',
                                    'Declined' => 'bg-rose-100 text-rose-700',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 align-top">
                                    <input type="checkbox" name="ids[]" value="{{ $prescription->id }}" form="prescriptionBulkActionForm" class="prescription-row-checkbox h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="font-semibold text-slate-800">{{ $prescription->user?->name ?? 'Unassigned patient' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $prescription->user?->email ?? $prescription->email ?? 'No email' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="font-semibold text-slate-800">{{ $prescription->name ?? 'Prescription' }}</p>
                                    <p class="mt-1 max-w-xs text-sm text-slate-500">{{ $prescription->medications ?? 'No medication notes' }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $prescription->dosage ?? 'No dosage' }} / {{ $prescription->frequency ?? 'No frequency' }}</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $prescription->quantity ?? 'No quantity' }} @if($prescription->start_date || $prescription->end_date) / {{ $prescription->start_date?->format('M d, Y') ?? 'No start' }} - {{ $prescription->end_date?->format('M d, Y') ?? 'No end' }} @endif</p>
                                    <p class="mt-1 text-xs text-slate-500">Taken {{ (int) ($prescription->taken_count ?? 0) }} time(s){{ $prescription->last_taken_at ? ' / last '.$prescription->last_taken_at->format('M d, Y g:i A') : '' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="mb-2 text-sm font-semibold text-slate-700">{{ $prescription->doctor ?? 'Not assigned' }}</p>
                                    <form method="POST" action="{{ route('admin.prescriptions.assignment', $prescription) }}" class="min-w-56">
                                        @csrf
                                        @method('PATCH')
                                        <div class="grid gap-2">
                                            <select name="assigned_staff_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                                                <option value="">Unassigned</option>
                                                @foreach($staffMembers as $staff)
                                                    <option value="{{ $staff->id }}" {{ (int) $prescription->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>
                                                        {{ $staff->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input name="doctor" value="{{ $prescription->doctor }}" placeholder="Doctor/provider name" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                                            <button type="submit" class="rounded-xl bg-indigo-700 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-800">
                                                Save Assignment
                                            </button>
                                        </div>
                                    </form>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">{{ $rxStatus }}</span>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-col gap-2">
                                        <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $refillClass }}">{{ $refillStatus }}</span>
                                        <span class="text-xs text-slate-500">Available: <span class="font-semibold">{{ $refillAvailable ? 'Yes' : 'No' }}</span></span>
                                        <span class="text-xs text-slate-500">Remaining: <span class="font-semibold">{{ (int) ($prescription->refill_count ?? 0) }}</span></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.prescriptions.refill.toggle', $prescription->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-slate-700 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                                {{ $refillAvailable ? 'Disable refill' : 'Enable refill' }}
                                            </button>
                                        </form>

                                        @if($refillStatus === 'Pending')
                                            <form method="POST" action="{{ route('admin.prescriptions.refill.approve', $prescription->id) }}">
                                                @csrf
                                                <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700" onclick="return confirm('Approve refill request?');">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.prescriptions.refill.decline', $prescription->id) }}">
                                                @csrf
                                                <button type="submit" class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700" onclick="return confirm('Decline refill request?');">
                                                    Decline
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.prescriptions.destroy', $prescription->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl bg-rose-700 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-800" onclick="return confirm('Delete this prescription?');">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <tr class="bg-slate-50/70">
                                <td colspan="7" class="px-6 py-4">
                                    <details class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <summary class="cursor-pointer text-sm font-semibold text-indigo-700">Edit prescription details</summary>

                                        <form method="POST" action="{{ route('admin.prescriptions.update', $prescription->id) }}" class="mt-4">
                                            @csrf
                                            @method('PATCH')
                                            <div class="grid gap-4 lg:grid-cols-4">
                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Patient</label>
                                                    <select name="user_id" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                        @foreach($patients as $patient)
                                                            <option value="{{ $patient->id }}" {{ (int) $prescription->user_id === (int) $patient->id ? 'selected' : '' }}>
                                                                {{ $patient->name }} - {{ $patient->email }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Medication name</label>
                                                    <input
                                                        list="commonMedicineList"
                                                        name="name"
                                                         value="{{ $prescription->name }}"
                                                         required
                                                         placeholder="Search or type medicine name"
                                                         class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Dosage</label>
                                                    <input
                                                        list="dosageList"
                                                        name="dosage"
                                                        value="{{ $prescription->dosage }}"
                                                         placeholder="Select or type dosage"
                                                         class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Frequency</label>
                                                    <input
                                                        list="frequencyList"
                                                        name="frequency"
                                                        value="{{ $prescription->frequency }}"
                                                         placeholder="Select or type frequency"
                                                         class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Quantity / Supply</label>
                                                    <input name="quantity" value="{{ $prescription->quantity }}" placeholder="20 tablets, 7 days" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Doctor</label>
                                                    <input name="doctor" value="{{ $prescription->doctor }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Start Date</label>
                                                    <input type="date" name="start_date" value="{{ $prescription->start_date?->toDateString() }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">End Date</label>
                                                    <input type="date" name="end_date" value="{{ $prescription->end_date?->toDateString() }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Assigned Staff</label>
                                                    <select name="assigned_staff_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                                        <option value="">Unassigned</option>
                                                        @foreach($staffMembers as $staff)
                                                            <option value="{{ $staff->id }}" {{ (int) $prescription->assigned_staff_id === (int) $staff->id ? 'selected' : '' }}>
                                                                {{ $staff->name }} - {{ $staff->email }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                                                    <select name="status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                                        @foreach($statusOptions as $status)
                                                            <option value="{{ $status }}" {{ $rxStatus === $status ? 'selected' : '' }}>{{ $status }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Refills</label>
                                                    <input type="number" min="0" max="24" name="refill_count" value="{{ (int) ($prescription->refill_count ?? 0) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">
                                                </div>

                                                <div class="flex items-end">
                                                    <label class="flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">
                                                        <input type="checkbox" name="refill_available" value="1" {{ $refillAvailable ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                                        Refill available
                                                    </label>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Medication details</label>
                                                    <textarea name="medications" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ $prescription->medications }}</textarea>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Instructions</label>
                                                    <textarea name="instructions" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ $prescription->instructions }}</textarea>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Pharmacy notes</label>
                                                    <textarea name="pharmacy_notes" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ $prescription->pharmacy_notes }}</textarea>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Patient notes</label>
                                                    <textarea name="patient_notes" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-100">{{ $prescription->patient_notes }}</textarea>
                                                </div>
                                            </div>

                                            <div class="mt-4 flex justify-end">
                                                <button type="submit" class="rounded-2xl bg-indigo-700 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-800">
                                                    Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-6 py-4">
                {{ $prescriptions->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                    <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-800">No prescriptions found</h3>
                <p class="mt-2 text-sm text-slate-500">Try changing your filters or issue a prescription to a patient.</p>
            </div>
        @endif
    </div>

    <!-- DataLists for autocomplete -->
    <datalist id="commonMedicineList">
        @foreach($commonMedicines as $medicine)
            <option value="{{ $medicine['name'] }}">
                {{ $medicine['type'] }} | {{ $medicine['brands'] }}
            </option>
        @endforeach
    </datalist>

    <datalist id="dosageList">
        @foreach($commonDosages as $dosage)
            <option value="{{ $dosage }}">
        @endforeach
    </datalist>

    <datalist id="frequencyList">
        @foreach($commonFrequencies as $freq)
            <option value="{{ $freq }}">
        @endforeach
    </datalist>
</div>

<script>
    // Prescription template functionality
    function loadTemplate(template) {
        // Update form fields with template data
        const nameField = document.querySelector('input[name="name"]');
        const dosageField = document.querySelector('input[name="dosage"]');
        const frequencyField = document.querySelector('input[name="frequency"]');
        const instructionsField = document.querySelector('textarea[name="instructions"]');
        const medicationsField = document.querySelector('textarea[name="medications"]');

        if (nameField) nameField.value = template.medication;
        if (dosageField) dosageField.value = template.dosage;
        if (frequencyField) frequencyField.value = template.frequency;
        if (instructionsField) instructionsField.value = template.instructions;
        if (medicationsField) medicationsField.value = template.medications;

        // Scroll to form and highlight it
        const formSection = document.querySelector('.rounded-3xl.border-slate-200.bg-white.p-6.shadow-sm');
        if (formSection) {
            formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            formSection.classList.add('ring-2', 'ring-green-400');
            setTimeout(() => {
                formSection.classList.remove('ring-2', 'ring-green-400');
            }, 2000);
        }

        // Show success message
        showNotification('Template loaded: ' + template.name, 'success');
    }

    // Notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(notification => notification.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 z-50 rounded-lg px-4 py-3 text-sm font-medium shadow-lg transition-opacity duration-300 ${type === 'success' ? 'bg-green-500 text-white' : 'bg-blue-500 text-white'}`;

        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${type === 'success' ? 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' : 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'}"></path>
                </svg>
                ${message}
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    // Bulk prescription functionality
    function showBulkForm() {
        const bulkForm = document.getElementById('bulk-prescription-form');
        if (bulkForm) {
            bulkForm.classList.toggle('hidden');
            if (!bulkForm.classList.contains('hidden')) {
                bulkForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    function reusePrescription(id) {
        const editBlock = document.querySelector(`form[action$="/prescriptions/${id}"]`);
        if (editBlock) {
            editBlock.closest('details')?.setAttribute('open', 'open');
            editBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    // Initialize tooltips for template buttons
    document.addEventListener('DOMContentLoaded', function() {
        const templateButtons = document.querySelectorAll('button[onclick*="loadTemplate"]');
        templateButtons.forEach(button => {
            button.setAttribute('title', 'Click to load this prescription template');
        });

        const selectAll = document.getElementById('selectAllPrescriptions');
        const checkboxes = document.querySelectorAll('.prescription-row-checkbox');
        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            });
        }
    });
</script>

<!-- Bulk Prescription Form (Hidden by default) -->
<div id="bulk-prescription-form" class="hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm mt-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Bulk Prescription</h2>
        <p class="mt-1 text-sm text-slate-500">Issue the same prescription to multiple patients at once.</p>
    </div>

    <form method="POST" action="{{ route('admin.prescriptions.bulk') }}" class="space-y-6">
        @csrf

        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Select Multiple Patients</label>
                <select name="user_ids[]" multiple required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" style="min-height: 120px;">
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} - {{ $patient->email }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Hold Ctrl/Cmd to select multiple patients</p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Prescription Details</label>
                <div class="space-y-3">
                    <input
                        list="commonMedicineList"
                        name="bulk_name"
                        placeholder="Medication name"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                    >
                    <input
                        list="dosageList"
                        name="bulk_dosage"
                        placeholder="Dosage"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                    >
                    <input
                        list="frequencyList"
                        name="bulk_frequency"
                        placeholder="Frequency"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                    >
                    <input
                        name="bulk_quantity"
                        placeholder="Quantity / supply"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"
                    >
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Start Date</label>
                <input type="date" name="bulk_start_date" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">End Date</label>
                <input type="date" name="bulk_end_date" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
                <select name="bulk_status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                    @foreach($statusOptions as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Refill Count</label>
                <input type="number" min="0" max="24" name="bulk_refill_count" value="0" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Assigned Staff</label>
                <select name="bulk_assigned_staff_id" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                    <option value="">Unassigned</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }} - {{ $staff->email }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Doctor</label>
                <input name="bulk_doctor" placeholder="Doctor/provider name" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Instructions</label>
                <textarea name="bulk_instructions" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"></textarea>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">Pharmacy Notes</label>
                <textarea name="bulk_pharmacy_notes" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100"></textarea>
            </div>
        </div>

        <label class="flex w-fit items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <input type="checkbox" name="bulk_refill_available" value="1" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
            <span class="text-sm font-semibold text-slate-700">Allow refills for selected patients</span>
        </label>

        <div class="flex justify-end gap-3">
            <button type="button" onclick="showBulkForm()" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                Cancel
            </button>
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-6 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-green-700 hover:shadow-xl">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-16 0 9 9 0 0116 0z" />
                </svg>
                Issue Bulk Prescriptions
            </button>
        </div>
    </form>
</div>
@endsection
