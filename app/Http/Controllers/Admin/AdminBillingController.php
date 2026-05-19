<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\PortalNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminBillingController extends Controller
{
    private const STATUSES = ['Pending', 'Processing', 'Paid', 'Cancelled'];

    private const PAYMENT_METHODS = ['Cash', 'Online Payment', 'GCash', 'Card', 'Bank Transfer', 'Cashier Payment'];

    public function index(Request $request)
    {
        $query = Billing::query()
            ->with(['user', 'payments' => fn ($paymentQuery) => $paymentQuery->latest()])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'Overdue') {
                $query->where('status', '!=', 'Paid')->whereDate('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('issued_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('issued_date', '<=', $request->date_to);
        }

        $billings = $query->paginate(12)->withQueryString();

        $paymentQuery = Payment::query()
            ->with(['billing', 'user'])
            ->latest();

        if ($request->filled('payment_status')) {
            $paymentQuery->where('status', $request->payment_status);
        }

        $payments = $paymentQuery->take(12)->get();

        $stats = [
            'total' => Billing::count(),
            'pending' => Billing::where('status', 'Pending')->count(),
            'processing' => Billing::where('status', 'Processing')->count(),
            'paid' => Billing::where('status', 'Paid')->count(),
            'overdue' => Billing::where('status', '!=', 'Paid')->whereDate('due_date', '<', now()->toDateString())->count(),
            'outstanding' => Billing::whereNotIn('status', ['Paid', 'Cancelled'])->sum('amount'),
            'urgent' => Billing::where('priority', 'Urgent')->count(),
            'collected' => Billing::where('status', 'Paid')->sum('amount'),
        ];

        $patients = User::query()
            ->where('is_admin', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $categories = Billing::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $paymentMethods = self::PAYMENT_METHODS;

        return view('admin.billing.index', compact('billings', 'payments', 'stats', 'patients', 'categories', 'paymentMethods'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedBillingData($request);
        $data['invoice_number'] = $this->generateInvoiceNumber();

        $billing = Billing::create($this->normalizeBillingData($data));

        if ($billing->status === 'Paid') {
            $reference = $billing->payment_reference ?? ('MANUAL-'.now()->format('YmdHis'));

            $billing->update([
                'paid_at' => now(),
                'payment_method' => $billing->payment_method ?? 'Admin Entry',
                'payment_reference' => $reference,
            ]);

            Payment::create([
                'billing_id' => $billing->id,
                'user_id' => $billing->user_id,
                'amount' => $billing->amount,
                'method' => $billing->payment_method,
                'reference_number' => $reference,
                'status' => 'Success',
                'paid_at' => now(),
            ]);
        }

        $this->notifyUser(
            $billing->user_id,
            'info',
            'New invoice issued',
            'Invoice '.$billing->invoice_number.' has been added to your billing account.'
        );

        return back()->with('status', 'Invoice created successfully.');
    }

    public function update(Request $request, Billing $billing)
    {
        $data = $this->validatedBillingData($request, false);

        $billing->fill($this->normalizeBillingData($data));

        if ($billing->status === 'Paid') {
            $billing->paid_at = $billing->paid_at ?? now();
        } else {
            $billing->paid_at = null;
        }

        $billing->save();

        $this->notifyUser(
            $billing->user_id,
            'info',
            'Invoice updated',
            'Invoice '.$billing->invoice_number.' was updated.'
        );

        return back()->with('status', 'Invoice updated successfully.');
    }

    public function destroy(Billing $billing)
    {
        $userId = $billing->user_id;
        $invoiceNumber = $billing->invoice_number;

        $billing->delete();

        $this->notifyUser(
            $userId,
            'warning',
            'Invoice removed',
            'Invoice '.$invoiceNumber.' was removed from your billing account.'
        );

        return back()->with('status', 'Invoice deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:billings,id'],
            'action' => ['required', 'string', 'in:mark_paid,cancel,reopen,delete'],
            'payment_method' => ['nullable', 'string', Rule::in(self::PAYMENT_METHODS)],
        ]);

        $billings = Billing::whereIn('id', $data['ids'])->get();

        foreach ($billings as $billing) {
            if ($data['action'] === 'delete') {
                $userId = $billing->user_id;
                $invoiceNumber = $billing->invoice_number;
                $billing->delete();
                $this->notifyUser($userId, 'warning', 'Invoice removed', 'Invoice '.$invoiceNumber.' was removed from your billing account.');
                continue;
            }

            if ($data['action'] === 'cancel') {
                $billing->update(['status' => 'Cancelled', 'balance_due' => 0]);
                $this->notifyUser($billing->user_id, 'warning', 'Invoice cancelled', 'Invoice '.$billing->invoice_number.' was cancelled.');
                continue;
            }

            if ($data['action'] === 'reopen') {
                $billing->update(['status' => 'Pending', 'paid_at' => null, 'balance_due' => $billing->amount]);
                $this->notifyUser($billing->user_id, 'info', 'Invoice reopened', 'Invoice '.$billing->invoice_number.' is pending again.');
                continue;
            }

            if ($data['action'] === 'mark_paid' && $billing->status !== 'Paid') {
                $method = $data['payment_method'] ?? $billing->payment_method ?? 'Admin Entry';
                $reference = $billing->payment_reference ?? ('BULK-'.now()->format('YmdHis').'-'.$billing->id);

                Payment::create([
                    'billing_id' => $billing->id,
                    'user_id' => $billing->user_id,
                    'amount' => $billing->amount,
                    'method' => $method,
                    'reference_number' => $reference,
                    'status' => 'Success',
                    'paid_at' => now(),
                ]);

                $billing->update([
                    'status' => 'Paid',
                    'paid_at' => now(),
                    'payment_method' => $method,
                    'payment_reference' => $reference,
                    'balance_due' => 0,
                ]);

                $this->notifyUser($billing->user_id, 'success', 'Invoice marked paid', 'Invoice '.$billing->invoice_number.' has been marked paid.');
            }
        }

        return back()->with('status', 'Selected invoices updated successfully.');
    }

    public function markPaid(Request $request, Billing $billing)
    {
        if ($billing->status === 'Paid') {
            return back()->with('status', 'Invoice is already paid.');
        }

        $data = $request->validate([
            'payment_method' => ['nullable', 'string', Rule::in(self::PAYMENT_METHODS)],
            'payment_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $method = $data['payment_method'] ?? $billing->payment_method ?? 'Admin Entry';
        $reference = $data['payment_reference'] ?? $billing->payment_reference ?? ('MANUAL-'.now()->format('YmdHis'));

        Payment::create([
            'billing_id' => $billing->id,
            'user_id' => $billing->user_id,
            'amount' => $billing->amount,
            'method' => $method,
            'reference_number' => $reference,
            'status' => 'Success',
            'paid_at' => now(),
        ]);

        $billing->update([
            'status' => 'Paid',
            'paid_at' => now(),
            'payment_method' => $method,
            'payment_reference' => $reference,
            'balance_due' => 0,
        ]);

        $this->notifyUser(
            $billing->user_id,
            'success',
            'Invoice marked paid',
            'Invoice '.$billing->invoice_number.' has been marked paid.'
        );

        $message = 'Invoice marked as paid.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $billing->status
            ]);
        }

        return back()->with('status', $message);
    }

    public function approvePayment(Payment $payment)
    {
        if ($payment->status === 'Success') {
            return back()->with('status', 'Payment is already approved.');
        }

        $payment->update([
            'status' => 'Success',
            'paid_at' => now(),
        ]);

        $payment->billing->update([
            'status' => 'Paid',
            'paid_at' => now(),
            'payment_method' => $payment->method,
            'payment_reference' => $payment->reference_number,
            'balance_due' => 0,
        ]);

        $this->notifyUser(
            $payment->user_id,
            'success',
            'Payment approved',
            'Your payment for invoice '.($payment->billing?->invoice_number ?? '').' was approved.'
        );

        $message = 'Payment approved and invoice marked paid.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'status' => $payment->status
            ]);
        }

        return back()->with('status', $message);
    }

    public function declinePayment(Payment $payment)
    {
        if ($payment->status === 'Declined') {
            return back()->with('status', 'Payment is already declined.');
        }

        $payment->update([
            'status' => 'Declined',
        ]);

        $hasOtherPendingPayment = $payment->billing
            ->payments()
            ->where('id', '!=', $payment->id)
            ->where('status', 'Pending')
            ->exists();

        if (! $hasOtherPendingPayment && $payment->billing->status !== 'Paid') {
            $payment->billing->update([
                'status' => 'Pending',
                'paid_at' => null,
                'balance_due' => $payment->billing->amount,
            ]);
        }

        $this->notifyUser(
            $payment->user_id,
            'danger',
            'Payment declined',
            'Your payment for invoice '.($payment->billing?->invoice_number ?? '').' was declined. Please review and submit again.'
        );

        return back()->with('status', 'Payment declined.');
    }

    private function validatedBillingData(Request $request, bool $isCreate = true): array
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999.99'],
            'subtotal' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'discount_type' => ['nullable', 'in:fixed,percentage'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'line_items' => ['nullable', 'string', 'max:4000'],
            'status' => ['required', 'in:'.implode(',', self::STATUSES)],
            'priority' => ['required', 'in:Normal,Urgent'],
            'service_date' => ['nullable', 'date'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'issued_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', Rule::in(self::PAYMENT_METHODS)],
            'payment_reference' => ['nullable', 'string', 'max:255'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $patient = User::findOrFail($data['user_id']);

        if ($patient->is_admin) {
            throw ValidationException::withMessages([
                'user_id' => 'Choose a patient account, not an admin account.',
            ]);
        }

        return $data;
    }

    private function normalizeBillingData(array $data): array
    {
        $subtotal = (float) ($data['subtotal'] ?? $data['amount'] ?? 0);
        $discountValue = (float) ($data['discount'] ?? 0);
        $discountType = $data['discount_type'] ?? 'fixed';
        $tax = (float) ($data['tax'] ?? 0);

        // Calculate actual discount amount based on type
        $discountAmount = ($discountType === 'percentage')
            ? ($subtotal * $discountValue) / 100
            : $discountValue;

        $computedAmount = max($subtotal - $discountAmount + $tax, 0);
        $amount = array_key_exists('subtotal', $data) ? $computedAmount : (float) $data['amount'];
        $lineItems = $this->parseLineItems($data['line_items'] ?? null);

        $normalized = [
            'user_id' => (int) $data['user_id'],
            'category' => $this->emptyToNull($data['category'] ?? null),
            'description' => $this->emptyToNull($data['description'] ?? null),
            'line_items' => $lineItems,
            'subtotal' => $subtotal,
            'discount' => $discountValue, // Store the value (percentage or fixed amount)
            'discount_type' => $discountType,
            'tax' => $tax,
            'amount' => $amount,
            'balance_due' => $data['status'] === 'Paid' || $data['status'] === 'Cancelled' ? 0 : $amount,
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 'Normal',
            'service_date' => $data['service_date'] ?? null,
            'period_start' => $data['period_start'] ?? null,
            'period_end' => $data['period_end'] ?? null,
            'issued_date' => $data['issued_date'] ?? now()->toDateString(),
            'due_date' => $data['due_date'] ?? null,
            'payment_method' => $this->emptyToNull($data['payment_method'] ?? null),
            'payment_reference' => $this->emptyToNull($data['payment_reference'] ?? null),
            'admin_note' => $this->emptyToNull($data['admin_note'] ?? null),
        ];

        if (array_key_exists('invoice_number', $data)) {
            $normalized['invoice_number'] = $data['invoice_number'];
        }

        return $normalized;
    }

    public function exportCsv(Request $request)
    {
        $query = Billing::query()->with('user')->latest();
        $this->applyExportFilters($query, $request);
        $billings = $query->get();
        $columns = ['Invoice', 'Patient', 'Email', 'Category', 'Priority', 'Status', 'Subtotal', 'Discount', 'Tax', 'Total', 'Balance Due', 'Issued', 'Due', 'Paid At', 'Payment Method', 'Payment Reference', 'Description'];

        $callback = function () use ($billings, $columns) {
            $FH = fopen('php://output', 'w');
            fputcsv($FH, $columns);

            foreach ($billings as $billing) {
                fputcsv($FH, [
                    $billing->invoice_number,
                    $billing->user?->name,
                    $billing->user?->email,
                    $billing->category,
                    $billing->priority,
                    $billing->status,
                    $billing->subtotal,
                    $billing->discount,
                    $billing->tax,
                    $billing->amount,
                    $billing->balance_due,
                    $billing->issued_date?->toDateString(),
                    $billing->due_date?->toDateString(),
                    $billing->paid_at?->toDateTimeString(),
                    $billing->payment_method,
                    $billing->payment_reference,
                    $billing->description,
                ]);
            }

            fclose($FH);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="billing-'.now()->format('YmdHis').'.csv"',
        ]);
    }

    private function applyExportFilters($query, Request $request): void
    {
        foreach (['status', 'category', 'priority', 'user_id'] as $filter) {
            if ($request->filled($filter) && $request->{$filter} !== 'Overdue') {
                $query->where($filter, $request->{$filter});
            }
        }

        if ($request->status === 'Overdue') {
            $query->where('status', '!=', 'Paid')->whereDate('due_date', '<', now()->toDateString());
        }

        if ($request->filled('date_from')) {
            $query->whereDate('issued_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('issued_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('payment_reference', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }
    }

    private function parseLineItems(?string $value): ?array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        return collect(preg_split('/\r\n|\r|\n/', $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';
        $next = Billing::where('invoice_number', 'like', $prefix.'%')->count() + 1;

        do {
            $invoiceNumber = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Billing::where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }

    private function emptyToNull(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function notifyUser(?int $userId, string $type, string $title, string $body): void
    {
        if (! $userId) {
            return;
        }

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'action_url' => route('billing.index'),
        ]);
    }
}
