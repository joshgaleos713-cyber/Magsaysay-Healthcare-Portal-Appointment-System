@extends('layouts.user')

@section('content')
@php
    $billings = collect($billings ?? []);
    $payments = collect($payments ?? []);

    $totalInvoices = $billings->count();
    $paidInvoices = $billings->where('status', 'Paid')->count();
    $processingInvoices = $billings->where('status', 'Processing')->count();
    $overdueInvoices = $billings->filter(fn ($billing) => $billing->is_overdue)->count();
    $outstandingAmount = $billings->whereNotIn('status', ['Paid', 'Cancelled'])->sum(fn ($billing) => (float) $billing->amount);
    $paymentMethods = ['Cash', 'Online Payment', 'GCash', 'Card', 'Bank Transfer', 'Cashier Payment'];
@endphp

<div class="space-y-8">
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 via-green-700 to-emerald-600 px-6 py-10 text-white shadow-xl lg:px-10">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-10 left-0 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-100">Patient Portal</p>
                <h1 class="mt-3 text-3xl font-bold md:text-4xl">Billing & Payments</h1>
                <p class="mt-3 max-w-2xl text-sm text-emerald-50 md:text-base">
                    Review invoices, submit payments, and track verification status.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <a href="{{ route('dashboard') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">Dashboard</a>
                <a href="{{ route('appointments.index') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">Appointments</a>
                <a href="{{ route('notifications.user') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">Notifications</a>
                <a href="{{ route('messages.index') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">Support</a>
            </div>
        </div>
    </section>

    @if(session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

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

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Invoices</p>
            <h3 class="mt-2 text-3xl font-bold text-slate-800">{{ $totalInvoices }}</h3>
            <p class="mt-2 text-xs text-slate-500">All invoices in your account</p>
        </div>

        <div class="rounded-3xl border border-green-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Paid</p>
            <h3 class="mt-2 text-3xl font-bold text-green-700">{{ $paidInvoices }}</h3>
            <p class="mt-2 text-xs text-slate-500">Completed payments</p>
        </div>

        <div class="rounded-3xl border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Processing</p>
            <h3 class="mt-2 text-3xl font-bold text-amber-600">{{ $processingInvoices }}</h3>
            <p class="mt-2 text-xs text-slate-500">Awaiting admin verification</p>
        </div>

        <div class="rounded-3xl border border-green-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Outstanding Balance</p>
            <h3 class="mt-2 text-3xl font-bold text-slate-800">PHP {{ number_format($outstandingAmount, 2) }}</h3>
            <p class="mt-2 text-xs text-slate-500">{{ $overdueInvoices }} overdue invoice{{ $overdueInvoices === 1 ? '' : 's' }}</p>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2">
                <button data-filter="all" class="invoice-filter rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">All</button>
                <button data-filter="pending" class="invoice-filter rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Pending</button>
                <button data-filter="processing" class="invoice-filter rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Processing</button>
                <button data-filter="paid" class="invoice-filter rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Paid</button>
                <button data-filter="overdue" class="invoice-filter rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Overdue</button>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <input id="invoiceSearch" type="text" placeholder="Search invoice or category"
                    class="rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                <button id="printStatementBtn" type="button" class="rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                    Print Statement
                </button>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-800">Invoices</h2>
                    <p class="text-sm text-slate-500">Current bills, due dates, and payment actions.</p>
                </div>

                <div id="invoiceList" class="space-y-4">
                    @forelse($billings as $billing)
                        @php
                            $status = $billing->status ?? 'Pending';
                            $isOverdue = $billing->is_overdue;
                            $hasPendingPayment = $billing->payments->where('status', 'Pending')->isNotEmpty();
                            $latestPayment = $billing->payments->first();
                            $statusClass = match($status) {
                                'Paid' => 'bg-green-100 text-green-700',
                                'Processing' => 'bg-blue-100 text-blue-700',
                                'Cancelled' => 'bg-slate-100 text-slate-700',
                                default => $isOverdue ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700',
                            };
                        @endphp

                        <div
                            class="invoice-card rounded-3xl border border-slate-200 p-5 transition hover:shadow-md"
                            data-id="{{ strtolower($billing->invoice_number) }}"
                            data-category="{{ strtolower($billing->category ?? 'general') }}"
                            data-status="{{ strtolower($status) }}"
                            data-overdue="{{ $isOverdue ? 'true' : 'false' }}"
                        >
                            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <h3 class="text-lg font-semibold text-slate-800">{{ $billing->invoice_number }}</h3>
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ $isOverdue && $status !== 'Paid' ? 'Overdue' : $status }}
                                        </span>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                            {{ $billing->category ?? 'General' }}
                                        </span>
                                    </div>

                                    @if($billing->description)
                                        <p class="mt-3 text-sm text-slate-600">{{ $billing->description }}</p>
                                    @endif

                                     <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                         @if($billing->service_date || $billing->period_start || $billing->period_end)
                                             <div class="rounded-2xl bg-slate-50 px-4 py-3 sm:col-span-2 lg:col-span-3">
                                                 <p class="text-xs uppercase tracking-wide text-slate-500">Service Coverage</p>
                                                 <p class="mt-1 text-sm font-semibold text-slate-800">
                                                     Service: {{ $billing->service_date?->format('Y-m-d') ?? 'N/A' }}
                                                     @if($billing->period_start || $billing->period_end)
                                                         / Period: {{ $billing->period_start?->format('Y-m-d') ?? 'N/A' }} - {{ $billing->period_end?->format('Y-m-d') ?? 'N/A' }}
                                                     @endif
                                                 </p>
                                             </div>
                                         @endif

                                         <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                             <p class="text-xs uppercase tracking-wide text-slate-500">Invoice Date</p>
                                             <p class="mt-1 text-sm font-semibold text-slate-800">{{ $billing->issued_date && $billing->issued_date instanceof \Carbon\Carbon ? $billing->issued_date->format('Y-m-d') : 'N/A' }}</p>
                                         </div>

                                         <div class="rounded-2xl {{ $isOverdue ? 'bg-red-50 border border-red-200' : 'bg-slate-50' }} px-4 py-3">
                                             <p class="text-xs uppercase tracking-wide {{ $isOverdue ? 'text-red-500' : 'text-slate-500' }}">Due Date</p>
                                             <p class="mt-1 text-sm font-semibold {{ $isOverdue ? 'text-red-700' : 'text-slate-800' }}">{{ $billing->due_date && $billing->due_date instanceof \Carbon\Carbon ? $billing->due_date->format('Y-m-d') : 'N/A' }}</p>
                                             @if($isOverdue)
                                                 <p class="mt-1 text-xs text-red-600">⚠️ Overdue by {{ $billing->due_date ? $billing->due_date->diffInDays(now()) : 0 }} days</p>
                                             @endif
                                         </div>

                                         <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                             <p class="text-xs uppercase tracking-wide text-slate-500">Amount Breakdown</p>
                                             <div class="mt-1 space-y-1">
                                                 @if((float) $billing->subtotal > 0)
                                                     <p class="text-xs text-slate-600">Subtotal: <span class="font-semibold">PHP {{ number_format((float) $billing->subtotal, 2) }}</span></p>
                                                 @endif
                                                 @if((float) $billing->discount > 0)
                                                     <p class="text-xs text-green-600">Discount: -PHP {{ number_format((float) $billing->discount, 2) }}</span></p>
                                                 @endif
                                                 @if((float) $billing->tax > 0)
                                                     <p class="text-xs text-slate-600">Tax/Fees: +PHP {{ number_format((float) $billing->tax, 2) }}</span></p>
                                                 @endif
                                                 <p class="text-sm font-bold text-slate-800">Total: PHP {{ number_format((float) $billing->amount, 2) }}</p>
                                                 <p class="text-xs text-slate-500">Balance due: PHP {{ number_format((float) ($billing->balance_due ?? $billing->amount), 2) }}</p>
                                             </div>
                                         </div>

                                         <div class="rounded-2xl bg-slate-50 px-4 py-3 sm:col-span-2 lg:col-span-3">
                                             <p class="text-xs uppercase tracking-wide text-slate-500">Payment Status</p>
                                             <div class="mt-1 flex items-center gap-2">
                                                 <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                                     {{ $isOverdue && $status !== 'Paid' ? 'Overdue' : $status }}
                                                 </span>
                                                 <div class="flex-1">
                                                     @if($status === 'Pending')
                                                         <div class="w-full bg-slate-200 rounded-full h-2">
                                                             <div class="bg-amber-500 h-2 rounded-full" style="width: 25%"></div>
                                                         </div>
                                                         <p class="text-xs text-slate-600 mt-1">Payment required - please submit payment</p>
                                                     @elseif($status === 'Processing')
                                                         <div class="w-full bg-slate-200 rounded-full h-2">
                                                             <div class="bg-blue-500 h-2 rounded-full" style="width: 75%"></div>
                                                         </div>
                                                         <p class="text-xs text-slate-600 mt-1">Payment submitted - awaiting admin verification</p>
                                                     @elseif($status === 'Paid')
                                                         <div class="w-full bg-slate-200 rounded-full h-2">
                                                             <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                                                         </div>
                                                         <p class="text-xs text-slate-600 mt-1">Payment completed successfully</p>
                                                     @elseif($status === 'Cancelled')
                                                         <div class="w-full bg-slate-200 rounded-full h-2">
                                                             <div class="bg-slate-500 h-2 rounded-full" style="width: 100%"></div>
                                                         </div>
                                                         <p class="text-xs text-slate-600 mt-1">Invoice cancelled</p>
                                                     @else
                                                         <p class="text-xs text-slate-600">Unknown status</p>
                                                     @endif
                                                 </div>
                                             </div>
                                             @if($billing->payment_reference)
                                                 <p class="mt-1 text-xs text-slate-500">Reference: {{ $billing->payment_reference }}</p>
                                             @endif
                                         </div>
                                     </div>

                                    @if($billing->line_items || (float) $billing->discount > 0 || (float) $billing->tax > 0)
                                        <div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                            <p class="text-xs uppercase tracking-wide text-slate-500">Invoice Breakdown</p>
                                            @if($billing->line_items)
                                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-slate-700">
                                                    @foreach($billing->line_items as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            <div class="mt-3 grid gap-2 text-sm text-slate-700 sm:grid-cols-3">
                                                 <p>Subtotal: <span class="font-semibold">PHP {{ number_format((float) ($billing->subtotal ?? $billing->amount), 2) }}</span></p>
                                                 <p>Discount:
                                                     <span class="font-semibold">
                                                         -PHP {{ number_format((float) $billing->discount_amount, 2) }}
                                                         @if($billing->discount_type === 'percentage')
                                                             ({{ number_format((float) $billing->discount, 2) }}%)
                                                         @endif
                                                     </span>
                                                 </p>
                                                 <p>Tax/Fees: <span class="font-semibold">+PHP {{ number_format((float) ($billing->tax ?? 0), 2) }}</span></p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($billing->admin_note)
                                        <div class="mt-3 rounded-2xl border border-amber-100 bg-amber-50 px-4 py-3">
                                            <p class="text-xs uppercase tracking-wide text-amber-700">Admin Note</p>
                                            <p class="mt-1 text-sm text-slate-700">{{ $billing->admin_note }}</p>
                                        </div>
                                    @endif

                                    @if($latestPayment)
                                        <div class="mt-3 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                                            <p class="text-xs uppercase tracking-wide text-slate-500">Latest Payment</p>
                                            <p class="mt-1 text-sm text-slate-700">
                                                {{ $latestPayment->method ?? 'Payment' }} / {{ $latestPayment->reference_number ?? 'No reference' }} / {{ $latestPayment->status }}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-2 lg:w-48 lg:flex-col">
                                    @if($status === 'Paid')
                                        <button type="button" class="print-receipt-btn rounded-2xl bg-green-100 px-4 py-3 text-sm font-semibold text-green-700" data-invoice="{{ $billing->invoice_number }}">
                                            Print Receipt
                                        </button>
                                    @elseif($status === 'Cancelled')
                                        <button type="button" disabled class="rounded-2xl bg-slate-200 px-4 py-3 text-sm font-semibold text-slate-500">
                                            Cancelled
                                        </button>
                                    @elseif($hasPendingPayment || $status === 'Processing')
                                        <button type="button" disabled class="rounded-2xl bg-green-100 px-4 py-3 text-sm font-semibold text-green-700">
                                            Payment Submitted
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            class="open-payment-modal rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700"
                                            data-action="{{ route('billing.pay', $billing->id) }}"
                                            data-invoice="{{ $billing->invoice_number }}"
                                            data-amount="PHP {{ number_format((float) $billing->amount, 2) }}"
                                        >
                                            Pay Now
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center">
                            <h3 class="text-lg font-semibold text-slate-700">No billing records yet</h3>
                            <p class="mt-2 text-sm text-slate-500">Your invoices and payments will appear here once available.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800">Recent Payments</h2>
                <p class="mt-1 text-sm text-slate-500">Submitted and approved payment activity.</p>

                <div class="mt-5 space-y-3">
                    @forelse($payments->take(8) as $payment)
                        @php
                            $paymentClass = match($payment->status) {
                                'Success' => 'bg-green-100 text-green-700',
                                'Declined' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $payment->billing?->invoice_number ?? 'Invoice' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $payment->method ?? 'Payment' }} / {{ $payment->created_at && $payment->created_at instanceof \Carbon\Carbon ? $payment->created_at->format('Y-m-d') : '' }}</p>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $paymentClass }}">{{ $payment->status }}</span>
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-800">PHP {{ number_format((float) $payment->amount, 2) }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $payment->reference_number ?? 'No reference number' }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                            No payments submitted yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Payment Options</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    @foreach($paymentMethods as $method)
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">{{ $method }}</div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Billing Support</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="block font-medium text-slate-800">Email</span>
                        <span>billing@magsaysayhealthcare.com</span>
                    </div>
                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="block font-medium text-slate-800">Office Hours</span>
                        <span>Monday - Friday, 8:00 AM - 5:00 PM</span>
                    </div>
                </div>

                <a href="{{ route('messages.index') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Contact Billing Support
                </a>
            </div>
        </div>
    </section>
</div>

<div id="paymentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
    <div class="w-full max-w-2xl rounded-3xl bg-white p-6 shadow-2xl">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold text-slate-800">Submit Payment</h3>
                <p class="mt-1 text-sm text-slate-500">Your payment will be sent to admin for verification.</p>
            </div>
            <button type="button" id="closePaymentModal" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                Close
            </button>
        </div>

        <form id="paymentForm" method="POST" enctype="multipart/form-data" class="mt-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Selected Invoice</p>
                        <p id="modalInvoiceId" class="mt-1 text-lg font-bold text-slate-800">INV-000</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Amount Due</p>
                        <p id="modalInvoiceAmount" class="mt-1 text-lg font-bold text-slate-800">PHP 0.00</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Payment Method</label>
                        <select name="method" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" required>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Reference Number</label>
                        <input name="reference_number" type="text" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" placeholder="Transaction or receipt number">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Proof of Payment</label>
                        <input name="proof_image" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-800 file:mr-4 file:rounded-xl file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700">
                        <p class="mt-1 text-xs text-slate-400">Accepted: JPG, PNG, PDF up to 5MB.</p>
                    </div>

                    <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                        Submit Payment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="toast" class="fixed bottom-5 right-5 z-[60] hidden rounded-2xl bg-slate-900 px-5 py-3 text-sm font-medium text-white shadow-xl"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentModal = document.getElementById('paymentModal');
    const paymentForm = document.getElementById('paymentForm');
    const closePaymentModal = document.getElementById('closePaymentModal');
    const modalInvoiceId = document.getElementById('modalInvoiceId');
    const modalInvoiceAmount = document.getElementById('modalInvoiceAmount');
    const invoiceSearch = document.getElementById('invoiceSearch');
    const invoiceCards = Array.from(document.querySelectorAll('.invoice-card'));
    const filterButtons = Array.from(document.querySelectorAll('.invoice-filter'));
    const printStatementBtn = document.getElementById('printStatementBtn');
    const toast = document.getElementById('toast');

    let activeFilter = 'all';

    function openModal(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function showToast(message) {
        toast.textContent = message;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2200);
    }

    function applyFilters() {
        const query = (invoiceSearch.value || '').trim().toLowerCase();

        invoiceCards.forEach(card => {
            const id = card.dataset.id || '';
            const category = card.dataset.category || '';
            const status = card.dataset.status || '';
            const overdue = card.dataset.overdue || 'false';

            let matchesFilter = true;
            if (activeFilter === 'pending') matchesFilter = status === 'pending';
            if (activeFilter === 'processing') matchesFilter = status === 'processing';
            if (activeFilter === 'paid') matchesFilter = status === 'paid';
            if (activeFilter === 'overdue') matchesFilter = overdue === 'true';

            const matchesSearch = !query || id.includes(query) || category.includes(query);
            card.classList.toggle('hidden', !(matchesFilter && matchesSearch));
        });
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            activeFilter = this.dataset.filter;

            filterButtons.forEach(item => {
                item.classList.remove('bg-slate-900', 'text-white');
                item.classList.add('border', 'border-slate-300', 'text-slate-700');
            });

            this.classList.add('bg-slate-900', 'text-white');
            this.classList.remove('border', 'border-slate-300', 'text-slate-700');
            applyFilters();
        });
    });

    invoiceSearch.addEventListener('input', applyFilters);

    document.querySelectorAll('.open-payment-modal').forEach(button => {
        button.addEventListener('click', function () {
            paymentForm.action = this.dataset.action;
            modalInvoiceId.textContent = this.dataset.invoice || 'INV-000';
            modalInvoiceAmount.textContent = this.dataset.amount || 'PHP 0.00';
            openModal(paymentModal);
        });
    });

    closePaymentModal.addEventListener('click', () => closeModal(paymentModal));

    paymentModal.addEventListener('click', function (event) {
        if (event.target === paymentModal) {
            closeModal(paymentModal);
        }
    });

    printStatementBtn.addEventListener('click', () => window.print());

    document.querySelectorAll('.print-receipt-btn').forEach(button => {
        button.addEventListener('click', function () {
            showToast(`Preparing receipt for ${this.dataset.invoice}.`);
            window.print();
        });
    });
});
</script>
@endsection

