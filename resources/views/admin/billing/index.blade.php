@extends('layouts.admin.admin')

@section('content')
@php
    $patients = $patients ?? collect();
    $categories = $categories ?? collect();
    $statusOptions = ['Pending', 'Processing', 'Paid', 'Cancelled'];
    $paymentMethods = $paymentMethods ?? ['Cash', 'Online Payment', 'GCash', 'Card', 'Bank Transfer', 'Cashier Payment'];
    $billingTemplates = [
        [
            'name' => 'General Consultation',
            'category' => 'Consultation',
            'description' => 'General medical consultation and assessment.',
            'line_items' => "Consultation Fee - PHP 500\nMedical Certificate / Documentation - PHP 100",
            'subtotal' => '600.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Follow-up Visit',
            'category' => 'Consultation',
            'description' => 'Follow-up consultation visit.',
            'line_items' => "Follow-up Consultation - PHP 350\nDocumentation Fee - PHP 50",
            'subtotal' => '400.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Laboratory Package',
            'category' => 'Laboratory',
            'description' => 'Basic laboratory service package.',
            'line_items' => "CBC - PHP 250\nUrinalysis - PHP 150\nService Fee - PHP 100",
            'subtotal' => '500.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Advanced Lab Tests',
            'category' => 'Laboratory',
            'description' => 'Comprehensive laboratory testing package.',
            'line_items' => "CBC - PHP 250\nFBS - PHP 120\nLipid Profile - PHP 300\nUrinalysis - PHP 150\nService Fee - PHP 150",
            'subtotal' => '970.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Immunization',
            'category' => 'Immunization',
            'description' => 'Vaccine administration and related supplies.',
            'line_items' => "Vaccine - PHP 850\nAdministration Fee - PHP 150",
            'subtotal' => '1000.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Pediatric Checkup',
            'category' => 'Pediatric',
            'description' => 'Complete pediatric examination and vaccination.',
            'line_items' => "Pediatric Consultation - PHP 600\nVaccination - PHP 450\nGrowth Monitoring - PHP 200",
            'subtotal' => '1250.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Urgent Care',
            'category' => 'Urgent Care',
            'description' => 'Urgent consultation and immediate care services.',
            'line_items' => "Urgent Consultation - PHP 800\nSupplies / Procedure Fee - PHP 300",
            'subtotal' => '1100.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Urgent',
        ],
        [
            'name' => 'Minor Surgery',
            'category' => 'Surgery',
            'description' => 'Minor surgical procedure and aftercare.',
            'line_items' => "Surgical Procedure - PHP 2500\nAnesthesia - PHP 500\nPost-op Care - PHP 300\nSupplies - PHP 200",
            'subtotal' => '3500.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Urgent',
        ],
        [
            'name' => 'Dental Cleaning',
            'category' => 'Dental',
            'description' => 'Professional dental cleaning and checkup.',
            'line_items' => "Dental Cleaning - PHP 800\nOral Examination - PHP 300\nFluoride Treatment - PHP 200",
            'subtotal' => '1300.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
        [
            'name' => 'Physical Therapy',
            'category' => 'Therapy',
            'description' => 'Physical therapy session and evaluation.',
            'line_items' => "Initial Assessment - PHP 500\nTherapy Session - PHP 400\nModalities - PHP 200",
            'subtotal' => '1100.00',
            'discount' => '0.00',
            'tax' => '0.00',
            'priority' => 'Normal',
        ],
    ];
    $taxTemplates = [
        ['label' => 'No tax / fee', 'value' => '0.00'],
        ['label' => 'Fixed service fee - PHP 50', 'value' => '50.00'],
        ['label' => 'Fixed service fee - PHP 100', 'value' => '100.00'],
        ['label' => 'Fixed processing fee - PHP 150', 'value' => '150.00'],
    ];

    $discountTemplates = [
        ['label' => 'No discount', 'type' => 'fixed', 'value' => '0.00'],
        ['label' => 'Senior Citizen Discount (20%)', 'type' => 'percentage', 'value' => '20.00'],
        ['label' => 'PWD Discount (20%)', 'type' => 'percentage', 'value' => '20.00'],
        ['label' => 'Student Discount (10%)', 'type' => 'percentage', 'value' => '10.00'],
        ['label' => 'Loyalty Discount (5%)', 'type' => 'percentage', 'value' => '5.00'],
        ['label' => 'Fixed PHP 50 off', 'type' => 'fixed', 'value' => '50.00'],
        ['label' => 'Fixed PHP 100 off', 'type' => 'fixed', 'value' => '100.00'],
        ['label' => 'Fixed PHP 200 off', 'type' => 'fixed', 'value' => '200.00'],
    ];

    $serviceCategories = [
        'General Medical Services',
        'Vaccination / Immunization',
        'Anti-Rabies & Animal Bite Treatment',
        'Maternal & Child Health',
        'Family Planning',
        'Nutrition Services',
        'Disease Prevention & Control',
        'Basic Laboratory Services',
        'Dental Services',
        'Special Programs',
        'Consultation',
        'Laboratory',
        'Immunization',
        'Urgent Care',
        'Surgery',
        'Therapy',
        'Pediatric',
        'Other'
    ];
@endphp

<div class="space-y-8">
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-green-900 via-slate-900 to-slate-800 px-6 py-8 text-white shadow-xl">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-10 left-0 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-slate-300">Billing Management</p>
                <h1 class="mt-2 text-3xl font-bold">Billing & Payments</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-200">
                    Create invoices, track balances, and verify patient payment submissions.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.billing.export', request()->query()) }}" class="w-fit rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    Export CSV
                </a>
                <a href="{{ route('admin.notifications.index') }}" class="w-fit rounded-2xl bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20">
                    View Notifications
                </a>
            </div>
        </div>
    </section>

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4">
            <p class="text-sm font-semibold text-rose-800">Please fix the following:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Invoices</p>
            <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ $stats['total'] ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pending</p>
            <h3 class="mt-2 text-3xl font-bold text-amber-700">{{ $stats['pending'] ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-green-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Processing</p>
            <h3 class="mt-2 text-3xl font-bold text-green-700">{{ $stats['processing'] ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Paid</p>
            <h3 class="mt-2 text-3xl font-bold text-emerald-700">{{ $stats['paid'] ?? 0 }}</h3>
        </div>
        <div class="rounded-3xl border border-rose-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Outstanding</p>
            <h3 class="mt-2 text-2xl font-bold text-rose-700">PHP {{ number_format((float) ($stats['outstanding'] ?? 0), 2) }}</h3>
        </div>
        <div class="rounded-3xl border border-red-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Urgent</p>
            <h3 class="mt-2 text-3xl font-bold text-red-700">{{ $stats['urgent'] ?? 0 }}</h3>
            <p class="mt-2 text-xs text-slate-500">Collected: PHP {{ number_format((float) ($stats['collected'] ?? 0), 2) }}</p>
        </div>
    </section>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-800">Create Invoice</h2>
            <p class="mt-1 text-sm text-slate-500">Invoices created here appear immediately in the selected patient's billing page.</p>
        </div>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Quick Billing Templates</h3>
                    <p class="mt-1 text-xs text-slate-500">Load common billing details, then adjust patient, dates, or amount if needed.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($billingTemplates as $template)
                        <button
                            type="button"
                            class="billing-template rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:border-green-300 hover:bg-green-50 hover:text-green-700 transition"
                            data-template='@json($template)'
                            title="Load {{ $template['name'] }} template"
                        >
                            {{ $template['name'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid gap-3 md:grid-cols-3">
                <div class="rounded-xl bg-white p-3 border border-slate-200">
                    <h4 class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Quick Actions</h4>
                    <div class="mt-2 flex flex-wrap gap-1">
                        <button type="button" id="duplicateLastInvoice" class="rounded-lg bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-100">Duplicate Last</button>
                        <button type="button" id="clearForm" class="rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Clear Form</button>
                        <button type="button" id="autoCalculate" class="rounded-lg bg-green-50 px-2 py-1 text-xs font-medium text-green-700 hover:bg-green-100">Auto Calculate</button>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-3 border border-slate-200">
                    <h4 class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Common Categories</h4>
                    <div class="mt-2 flex flex-wrap gap-1">
                        <button type="button" class="category-preset rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100" data-category="Consultation">Consultation</button>
                        <button type="button" class="category-preset rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100" data-category="Laboratory">Laboratory</button>
                        <button type="button" class="category-preset rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100" data-category="Immunization">Immunization</button>
                        <button type="button" class="category-preset rounded-lg bg-slate-50 px-2 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100" data-category="Urgent Care">Urgent Care</button>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-3 border border-slate-200">
                    <h4 class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Priority Settings</h4>
                    <div class="mt-2 flex flex-wrap gap-1">
                        <button type="button" class="priority-preset rounded-lg bg-green-50 px-2 py-1 text-xs font-medium text-green-700 hover:bg-green-100" data-priority="Normal">Normal</button>
                        <button type="button" class="priority-preset rounded-lg bg-red-50 px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-100" data-priority="Urgent">Urgent</button>
                    </div>
                </div>
            </div>
        </div>

        @if($patients->isEmpty())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                No patient accounts are available yet. Create a user account before issuing an invoice.
            </div>
        @else
            <form id="createBillingForm" method="POST" action="{{ route('admin.billing.store') }}">
                @csrf

                <!-- Patient & Basic Info Section -->
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="mb-4 text-sm font-bold text-slate-800 uppercase tracking-wide">Patient & Basic Information</h3>
                    <div class="grid gap-4 lg:grid-cols-3">
                        <div class="lg:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-slate-700">Patient *</label>
                            <select name="user_id" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                <option value="">Select patient</option>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}" {{ (string) old('user_id') === (string) $patient->id ? 'selected' : '' }}>
                                        {{ $patient->name }} - {{ $patient->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Category</label>
                            <select name="category" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                <option value="">Select service category</option>
                                @foreach($serviceCategories as $category)
                                    <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Priority</label>
                            <select name="priority" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                <option value="Normal" {{ old('priority', 'Normal') === 'Normal' ? 'selected' : '' }}>Normal</option>
                                <option value="Urgent" {{ old('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Financial Details Section -->
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="mb-4 text-sm font-bold text-slate-800 uppercase tracking-wide">Financial Details</h3>
                    <div class="grid gap-4 lg:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Subtotal</label>
                            <input type="number" step="0.01" min="0" name="subtotal" value="{{ old('subtotal') }}" placeholder="Base amount" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Discount</label>
                            <div class="grid gap-2">
                                <select id="discountPreset" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                    @foreach($discountTemplates as $discountTemplate)
                                        <option value="{{ $discountTemplate['type'] }}:{{ $discountTemplate['value'] }}">{{ $discountTemplate['label'] }}</option>
                                    @endforeach
                                    <option value="custom">Custom discount</option>
                                </select>
                                <div class="flex gap-2">
                                    <input type="number" step="0.01" min="0" name="discount" value="{{ old('discount', '0.00') }}" class="flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                    <select name="discount_type" id="discountType" class="rounded-2xl border border-slate-300 bg-white px-3 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                        <option value="fixed" {{ (old('discount_type', 'fixed') === 'fixed') ? 'selected' : '' }}>Fixed PHP</option>
                                        <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Percentage %</option>
                                    </select>
                                </div>
                                <p class="text-xs text-slate-500">
                                    <span id="discountExplanation">Fixed amount discount in PHP</span>
                                </p>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Tax / Fees</label>
                            <div class="grid gap-2">
                                <select id="taxPreset" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                    @foreach($taxTemplates as $taxTemplate)
                                        <option value="{{ $taxTemplate['value'] }}">{{ $taxTemplate['label'] }}</option>
                                    @endforeach
                                    <option value="custom">Custom amount</option>
                                </select>
                                <input type="number" step="0.01" min="0" name="tax" value="{{ old('tax', '0.00') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Total Amount *</label>
                            <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount') }}" required readonly class="w-full rounded-2xl border border-green-300 bg-green-50 px-4 py-3 text-slate-800 shadow-sm">
                            <p class="mt-1 text-xs text-slate-500">Auto-calculated</p>
                        </div>
                    </div>
                </div>

                <!-- Dates & Status Section -->
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="mb-4 text-sm font-bold text-slate-800 uppercase tracking-wide">Dates & Status</h3>
                    <div class="grid gap-4 lg:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Issued Date</label>
                            <input type="date" name="issued_date" value="{{ old('issued_date', now()->toDateString()) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Due Date</label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Service Date</label>
                            <input type="date" name="service_date" value="{{ old('service_date') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                            <select name="status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                @foreach($statusOptions as $status)
                                    <option value="{{ $status }}" {{ old('status', 'Pending') === $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Additional Details Section -->
                <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4">
                    <h3 class="mb-4 text-sm font-bold text-slate-800 uppercase tracking-wide">Additional Details</h3>
                    <div class="grid gap-4 lg:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                            <textarea name="description" rows="3" placeholder="Brief description of services" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Line Items</label>
                            <textarea name="line_items" rows="3" placeholder="One item per line, e.g. Consultation - PHP 500" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ old('line_items') }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Admin Note</label>
                            <textarea name="admin_note" rows="3" placeholder="Internal notes (not visible to patient)" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ old('admin_note') }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Payment Method</label>
                            <select name="payment_method" id="payment_method" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                <option value="">No payment yet</option>
                                @foreach($paymentMethods as $method)
                                    <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                            <div class="mt-3">
                                <label class="mb-2 block text-sm font-medium text-slate-700">Payment Reference</label>
                                <input name="payment_reference" id="payment_reference" value="{{ old('payment_reference') }}" placeholder="Transaction ID, receipt number, reference number" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                <p class="mt-1 text-xs text-slate-500">
                                    <strong>What is this?</strong> Enter the transaction reference number from the payment (e.g., GCash reference, bank transaction ID, or receipt number).
                                    This helps verify and track payments.
                                </p>
                                <div class="mt-2 rounded-lg bg-green-50 p-3">
                                    <p class="text-xs text-green-700">
                                        <strong>GCash Account:</strong> For GCash payments, use account number: <strong>0917-123-4567</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="submit" class="rounded-2xl bg-green-700 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-green-800">
                        Create Invoice
                    </button>
                </div>
            </form>
        @endif
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.billing.index') }}">
            <div class="grid gap-4 md:grid-cols-6">
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Search</label>
                    <input name="search" value="{{ request('search') }}" placeholder="Invoice, patient, category, reference" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Invoice Status</label>
                    <select name="status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        <option value="">All</option>
                        @foreach([...$statusOptions, 'Overdue'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Status</label>
                    <select name="payment_status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        <option value="">All</option>
                        @foreach(['Pending', 'Success', 'Declined'] as $status)
                            <option value="{{ $status }}" {{ request('payment_status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Patient</label>
                    <select name="user_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        <option value="">All Patients</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ request('user_id') == $patient->id ? 'selected' : '' }}>{{ $patient->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Priority</label>
                    <select name="priority" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                        <option value="">All</option>
                        <option value="Normal" {{ request('priority') === 'Normal' ? 'selected' : '' }}>Normal</option>
                        <option value="Urgent" {{ request('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Issued From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Issued To</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">Apply Filters</button>
                <a href="{{ route('admin.billing.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Reset</a>
                <a href="{{ route('admin.billing.export', request()->query()) }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Export CSV</a>
            </div>
        </form>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-xl font-bold text-slate-800">Payment Verification</h2>
            <p class="mt-1 text-sm text-slate-500">Approve successful submissions or decline invalid references.</p>
        </div>

        @if($payments->count())
            <div class="divide-y divide-slate-200">
                @foreach($payments as $payment)
                    @php
                        $paymentClass = match($payment->status) {
                            'Success' => 'bg-emerald-100 text-emerald-700',
                            'Declined' => 'bg-rose-100 text-rose-700',
                            default => 'bg-amber-100 text-amber-700',
                        };
                    @endphp
                    <div class="px-6 py-5">
                        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-slate-800">{{ $payment->billing?->invoice_number ?? 'Invoice' }}</p>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $paymentClass }}">{{ $payment->status }}</span>
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ $payment->user?->name ?? 'Patient' }} / {{ $payment->user?->email ?? 'No email' }}</p>
                                <p class="mt-2 text-sm text-slate-700">PHP {{ number_format((float) $payment->amount, 2) }} via {{ $payment->method ?? 'Unknown method' }}</p>
                                <p class="mt-1 text-sm text-slate-500">Reference: {{ $payment->reference_number ?? 'No reference number' }}</p>
                                @if($payment->proof_image)
                                    <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="mt-2 inline-flex text-sm font-semibold text-green-700 hover:text-green-900">
                                        View proof of payment
                                    </a>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @if($payment->status === 'Pending')
                                    <form method="POST" action="{{ route('admin.billing.payments.approve', $payment->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700" onclick="return confirm('Approve this payment?');">
                                            Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.billing.payments.decline', $payment->id) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" onclick="return confirm('Decline this payment?');">
                                            Decline
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <h3 class="text-lg font-semibold text-slate-800">No payment submissions</h3>
                <p class="mt-2 text-sm text-slate-500">Patient payments will appear here for verification.</p>
            </div>
        @endif
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-xl font-bold text-slate-800">Invoices List</h2>
            <p class="mt-1 text-sm text-slate-500">Edit invoice details, mark paid, or remove old entries.</p>
        </div>

        @if($billings->count())
            <form method="POST" action="{{ route('admin.billing.bulk-action') }}" id="billingBulkActionForm" class="hidden">@csrf</form>
            <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <label class="flex items-center gap-2 text-sm font-semibold text-slate-600">
                    <input type="checkbox" id="selectAllInvoices" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                    Select visible invoices
                </label>
                <div class="flex flex-wrap gap-2">
                    <select name="action" form="billingBulkActionForm" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                        <option value="mark_paid">Mark paid</option>
                        <option value="cancel">Cancel</option>
                        <option value="reopen">Reopen as pending</option>
                        <option value="delete">Delete</option>
                    </select>
                    <select name="payment_method" form="billingBulkActionForm" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}">{{ $method }}</option>
                        @endforeach
                    </select>
                    <button type="submit" form="billingBulkActionForm" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900" onclick="return confirm('Apply this action to selected invoices?');">Apply</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Select</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Patient</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Dates</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($billings as $billing)
                            @php
                                $status = $billing->status ?? 'Pending';
                                $isOverdue = $billing->is_overdue;
                                $statusClass = match($status) {
                                    'Paid' => 'bg-emerald-100 text-emerald-700',
                                    'Processing' => 'bg-green-100 text-green-700',
                                    'Cancelled' => 'bg-slate-100 text-slate-700',
                                    default => $isOverdue ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700',
                                };
                            @endphp
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-6 py-4 align-top">
                                    <input type="checkbox" name="ids[]" value="{{ $billing->id }}" form="billingBulkActionForm" class="invoice-row-checkbox h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="font-semibold text-slate-800">{{ $billing->invoice_number }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $billing->category ?? 'General' }}</p>
                                    <p class="mt-1 max-w-xs text-xs text-slate-400">{{ $billing->description ?? 'No description' }}</p>
                                    <p class="mt-1 text-xs font-semibold {{ ($billing->priority ?? 'Normal') === 'Urgent' ? 'text-rose-700' : 'text-slate-500' }}">{{ $billing->priority ?? 'Normal' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <p class="font-semibold text-slate-800">{{ $billing->user?->name ?? 'Patient' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $billing->user?->email ?? 'No email' }}</p>
                                </td>
                                <td class="px-6 py-4 align-top text-sm text-slate-800">
                                    <p class="font-semibold">PHP {{ number_format((float) $billing->amount, 2) }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Balance: PHP {{ number_format((float) ($billing->balance_due ?? $billing->amount), 2) }}</p>
                                     @if((float) $billing->discount > 0 || (float) $billing->tax > 0)
                                         <p class="mt-1 text-xs text-slate-400">
                                             Sub {{ number_format((float) $billing->subtotal, 2) }}
                                             @if((float) $billing->discount > 0)
                                                 / Disc {{ number_format((float) $billing->discount_amount, 2) }}
                                                 @if($billing->discount_type === 'percentage')
                                                     ({{ number_format((float) $billing->discount, 2) }}%)
                                                 @endif
                                             @endif
                                             / Tax {{ number_format((float) $billing->tax, 2) }}
                                         </p>
                                     @endif
                                </td>
                                <td class="px-6 py-4 align-top text-sm text-slate-700">
                                    <p>Issued: {{ $billing->issued_date && $billing->issued_date instanceof \Carbon\Carbon ? $billing->issued_date->format('Y-m-d') : 'N/A' }}</p>
                                    <p class="mt-1">Due: {{ $billing->due_date && $billing->due_date instanceof \Carbon\Carbon ? $billing->due_date->format('Y-m-d') : 'N/A' }}</p>
                                    @if($billing->service_date)
                                        <p class="mt-1 text-xs text-slate-500">Service: {{ $billing->service_date->format('Y-m-d') }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $isOverdue && $status !== 'Paid' ? 'Overdue' : $status }}
                                    </span>
                                    @if($billing->payment_reference)
                                        <p class="mt-2 text-xs text-slate-500">{{ $billing->payment_method ?? 'Payment' }} / {{ $billing->payment_reference }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        @if($status !== 'Paid' && $status !== 'Cancelled')
                                            <form method="POST" action="{{ route('admin.billing.mark-paid', $billing->id) }}" class="flex max-w-sm flex-wrap justify-end gap-2">
                                                @csrf
                                                <select name="payment_method" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700">
                                                    @foreach($paymentMethods as $method)
                                                        <option value="{{ $method }}" {{ ($billing->payment_method ?? 'Cash') === $method ? 'selected' : '' }}>{{ $method }}</option>
                                                    @endforeach
                                                </select>
                                                <input name="payment_reference" value="{{ $billing->payment_reference }}" placeholder="Reference" class="w-32 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                                                <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700" onclick="return confirm('Mark this invoice as paid?');">
                                                    Mark Paid
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.billing.destroy', $billing->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl bg-rose-700 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-800" onclick="return confirm('Delete this invoice?');">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <tr class="bg-slate-50/70">
                                <td colspan="7" class="px-6 py-4">
                                    <details class="rounded-2xl border border-slate-200 bg-white p-4">
                                        <summary class="cursor-pointer text-sm font-semibold text-green-700">Edit invoice details</summary>

                                        <form method="POST" action="{{ route('admin.billing.update', $billing->id) }}" class="mt-4">
                                            @csrf
                                            @method('PATCH')
                                            <div class="grid gap-4 lg:grid-cols-4">
                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Patient</label>
                                                    <select name="user_id" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                        @foreach($patients as $patient)
                                                            <option value="{{ $patient->id }}" {{ (int) $billing->user_id === (int) $patient->id ? 'selected' : '' }}>
                                                                {{ $patient->name }} - {{ $patient->email }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Category</label>
                                                    <input name="category" value="{{ $billing->category }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Amount</label>
                                                    <input type="number" step="0.01" min="0" name="amount" value="{{ $billing->amount }}" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Subtotal</label>
                                                    <input type="number" step="0.01" min="0" name="subtotal" value="{{ $billing->subtotal }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                 <div>
                                                     <label class="mb-2 block text-sm font-medium text-slate-700">Discount</label>
                                                     <div class="grid gap-2">
                                                         <div class="flex gap-2">
                                                             <input type="number" step="0.01" min="0" name="discount" value="{{ $billing->discount }}" class="flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                             <select name="discount_type" class="rounded-2xl border border-slate-300 bg-white px-3 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                                 <option value="fixed" {{ ($billing->discount_type ?? 'fixed') === 'fixed' ? 'selected' : '' }}>Fixed PHP</option>
                                                                 <option value="percentage" {{ ($billing->discount_type ?? 'fixed') === 'percentage' ? 'selected' : '' }}>Percentage %</option>
                                                             </select>
                                                         </div>
                                                         <p class="text-xs text-slate-500">
                                                             @if(($billing->discount_type ?? 'fixed') === 'percentage')
                                                                 Percentage discount applied to subtotal
                                                             @else
                                                                 Fixed amount discount in PHP
                                                             @endif
                                                         </p>
                                                     </div>
                                                 </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Tax / Fees</label>
                                                    <input type="number" step="0.01" min="0" name="tax" value="{{ $billing->tax }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                                                    <select name="status" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                        @foreach($statusOptions as $option)
                                                            <option value="{{ $option }}" {{ $status === $option ? 'selected' : '' }}>{{ $option }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Priority</label>
                                                    <select name="priority" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                        <option value="Normal" {{ ($billing->priority ?? 'Normal') === 'Normal' ? 'selected' : '' }}>Normal</option>
                                                        <option value="Urgent" {{ ($billing->priority ?? 'Normal') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Issued Date</label>
                                                    <input type="date" name="issued_date" value="{{ $billing->issued_date && $billing->issued_date instanceof \Carbon\Carbon ? $billing->issued_date->format('Y-m-d') : '' }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Service Date</label>
                                                    <input type="date" name="service_date" value="{{ $billing->service_date?->format('Y-m-d') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Period Start</label>
                                                    <input type="date" name="period_start" value="{{ $billing->period_start?->format('Y-m-d') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Period End</label>
                                                    <input type="date" name="period_end" value="{{ $billing->period_end?->format('Y-m-d') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Due Date</label>
                                                    <input type="date" name="due_date" value="{{ $billing->due_date && $billing->due_date instanceof \Carbon\Carbon ? $billing->due_date->format('Y-m-d') : '' }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Method</label>
                                                    <select name="payment_method" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                        <option value="">No payment yet</option>
                                                        @foreach($paymentMethods as $method)
                                                            <option value="{{ $method }}" {{ $billing->payment_method === $method ? 'selected' : '' }}>{{ $method }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Reference</label>
                                                    <input name="payment_reference" value="{{ $billing->payment_reference }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                                                    <textarea name="description" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ $billing->description }}</textarea>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Line Items</label>
                                                    <textarea name="line_items" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ implode("\n", $billing->line_items ?? []) }}</textarea>
                                                </div>

                                                <div class="lg:col-span-2">
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">Admin Note</label>
                                                    <textarea name="admin_note" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100">{{ $billing->admin_note }}</textarea>
                                                </div>
                                            </div>

                                            <div class="mt-4 flex justify-end">
                                                <button type="submit" class="rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white hover:bg-green-800">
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
                {{ $billings->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <h3 class="text-lg font-semibold text-slate-800">No invoices found</h3>
                <p class="mt-2 text-sm text-slate-500">Try changing your filters or create an invoice for a patient.</p>
            </div>
        @endif
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllInvoices');
    const checkboxes = document.querySelectorAll('.invoice-row-checkbox');
    const createForm = document.getElementById('createBillingForm');
    const taxPreset = document.getElementById('taxPreset');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        });
    }

    function money(value) {
        const parsed = Number.parseFloat(value || 0);
        return Number.isFinite(parsed) ? parsed : 0;
    }

    function createField(name) {
        return createForm?.querySelector(`[name="${name}"]`);
    }

    function recalculateCreateTotal() {
        if (!createForm) return;

        const subtotalField = createField('subtotal');
        const discountField = createField('discount');
        const discountTypeField = document.getElementById('discountType');
        const taxField = createField('tax');
        const amountField = createField('amount');

        const subtotal = money(subtotalField?.value);
        const discountValue = money(discountField?.value);
        const discountType = discountTypeField?.value || 'fixed';
        const tax = money(taxField?.value);

        // Calculate actual discount amount
        let discountAmount = discountValue;
        if (discountType === 'percentage') {
            discountAmount = (subtotal * discountValue) / 100;
        }

        // Always calculate
        const total = Math.max(subtotal - discountAmount + tax, 0);
        amountField.value = total.toFixed(2);

        console.log('Calculation:', {
            subtotal,
            discountValue,
            discountType,
            discountAmount,
            tax,
            total
        });
    }

    document.querySelectorAll('.billing-template').forEach(button => {
        button.addEventListener('click', function() {
            const template = JSON.parse(this.dataset.template);
            populateForm(template);
            showToast(`Loaded ${template.name} template`);
        });
    });

    // Quick action buttons
    document.getElementById('duplicateLastInvoice')?.addEventListener('click', function() {
        // This would need to be implemented with AJAX to fetch last invoice
        showToast('Duplicate last invoice feature - coming soon');
    });

    document.getElementById('clearForm')?.addEventListener('click', function() {
        if (confirm('Clear all form fields?')) {
            document.getElementById('createBillingForm').reset();
            document.querySelector('input[name="issued_date"]').value = new Date().toISOString().split('T')[0];
            showToast('Form cleared');
        }
    });

    document.getElementById('autoCalculate')?.addEventListener('click', function() {
        calculateTotal();
        showToast('Total calculated automatically');
    });

    // Category presets
    document.querySelectorAll('.category-preset').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelector('input[name="category"]').value = this.dataset.category;
            showToast(`Category set to ${this.dataset.category}`);
        });
    });

    // Priority presets
    document.querySelectorAll('.priority-preset').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelector('select[name="priority"]').value = this.dataset.priority;
            showToast(`Priority set to ${this.dataset.priority}`);
        });
    });

    // Auto-calculate on input change
    ['subtotal', 'discount', 'tax'].forEach(field => {
        document.querySelector(`input[name="${field}"]`)?.addEventListener('input', calculateTotal);
    });

    // Handle tax preset selection
    document.getElementById('taxPreset')?.addEventListener('change', function() {
        const taxField = createField('tax');
        if (!taxField) return;

        if (this.value === 'custom') {
            // Allow manual entry
            taxField.readOnly = false;
            taxField.focus();
        } else {
            // Set preset value
            taxField.value = this.value;
            taxField.readOnly = false; // Allow editing but preset sets value
            recalculateCreateTotal();
        }
    });

    // Handle discount preset selection
    document.getElementById('discountPreset')?.addEventListener('change', function() {
        const discountField = createField('discount');
        const discountTypeField = document.getElementById('discountType');
        const discountExplanation = document.getElementById('discountExplanation');

        if (!discountField || !discountTypeField) return;

        if (this.value === 'custom') {
            // Allow manual entry
            discountField.readOnly = false;
            discountTypeField.disabled = false;
            discountField.focus();
            updateDiscountExplanation();
        } else {
            // Set preset value
            const [type, value] = this.value.split(':');
            discountTypeField.value = type;
            discountField.value = value;
            discountField.readOnly = false;
            discountTypeField.disabled = false;
            updateDiscountExplanation();
            recalculateCreateTotal();
        }
    });

    // Handle discount type change
    document.getElementById('discountType')?.addEventListener('change', function() {
        updateDiscountExplanation();
        recalculateCreateTotal();
    });

    function updateDiscountExplanation() {
        const discountTypeField = document.getElementById('discountType');
        const discountExplanation = document.getElementById('discountExplanation');

        if (discountTypeField && discountExplanation) {
            if (discountTypeField.value === 'percentage') {
                discountExplanation.textContent = 'Percentage discount applied to subtotal';
            } else {
                discountExplanation.textContent = 'Fixed amount discount in PHP';
            }
        }
    }

    function populateForm(template) {
        // Populate form fields with template data
        document.querySelector('input[name="category"]').value = template.category || '';
        document.querySelector('input[name="description"]').value = template.description || '';
        document.querySelector('textarea[name="line_items"]').value = template.line_items || '';
        document.querySelector('input[name="subtotal"]').value = template.subtotal || '';
        document.querySelector('input[name="discount"]').value = template.discount || '0.00';
        document.querySelector('input[name="tax"]').value = template.tax || '0.00';
        document.querySelector('input[name="amount"]').value = template.subtotal || '';
        document.querySelector('select[name="priority"]').value = template.priority || 'Normal';

        // Auto-calculate total
        calculateTotal();
    }

    function calculateTotal() {
        const subtotal = parseFloat(document.querySelector('input[name="subtotal"]').value) || 0;
        const discount = parseFloat(document.querySelector('input[name="discount"]').value) || 0;
        const tax = parseFloat(document.querySelector('input[name="tax"]').value) || 0;
        const total = subtotal - discount + tax;

        if (!isNaN(total)) {
            document.querySelector('input[name="amount"]').value = total.toFixed(2);
        }
    }

    function showToast(message) {
        // Simple toast implementation
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-slate-800 text-white px-4 py-2 rounded-lg text-sm z-50';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    }
            });

            recalculateCreateTotal();
            createForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    if (taxPreset) {
        taxPreset.addEventListener('change', function () {
            const taxField = createField('tax');
            if (!taxField) return;

            if (this.value === 'custom') {
                // Allow manual entry
                taxField.readOnly = false;
                taxField.focus();
            } else {
                // Set preset value
                taxField.value = this.value;
                taxField.readOnly = false; // Allow editing but preset sets value
                recalculateCreateTotal();
            }
        });
    }

    ['subtotal', 'discount', 'tax'].forEach(name => {
        const field = createField(name);
        field?.addEventListener('input', recalculateCreateTotal);
    });

    // Payment method change handler
    const paymentMethodField = createField('payment_method');
    const paymentReferenceField = createField('payment_reference');

    if (paymentMethodField) {
        paymentMethodField.addEventListener('change', function() {
            if (this.value === 'GCash' && !paymentReferenceField?.value) {
                paymentReferenceField.value = '09171234567'; // Default GCash account
                paymentReferenceField.placeholder = 'Enter GCash reference number';
            } else if (this.value === 'Cash') {
                paymentReferenceField.placeholder = 'Enter receipt number or reference';
            } else if (this.value === 'Online Payment') {
                paymentReferenceField.placeholder = 'Enter transaction ID or reference';
            } else {
                paymentReferenceField.placeholder = 'Transaction ID, receipt number, reference number';
            }
        });
    }

    // Initial calculation on page load
    setTimeout(() => {
        recalculateCreateTotal();

        // Sync tax preset with current value
        const taxField = createField('tax');
        const currentTaxValue = taxField?.value;
        if (currentTaxValue && taxPreset) {
            const matchingOption = Array.from(taxPreset.options).find(option =>
                option.value === currentTaxValue
            );
            if (matchingOption) {
                taxPreset.value = currentTaxValue;
            } else {
                taxPreset.value = 'custom';
            }
        }

        // Trigger initial payment method setup
        if (paymentMethodField) {
            paymentMethodField.dispatchEvent(new Event('change'));
        }
    }, 100);
});
</script>
@endsection


