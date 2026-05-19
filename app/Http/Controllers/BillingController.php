<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Payment;
use App\Models\PortalNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    private const PAYMENT_METHODS = ['Cash', 'Online Payment', 'GCash', 'Card', 'Bank Transfer', 'Cashier Payment'];

    public function index(Request $request)
    {
        $billings = Billing::query()
            ->with(['payments' => fn ($query) => $query->latest()])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $payments = Payment::query()
            ->with('billing')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('billing.index', compact('billings', 'payments'));
    }

    public function pay(Request $request, Billing $billing)
    {
        abort_unless((int) $billing->user_id === (int) $request->user()->id, 403);

        if ($billing->status === 'Paid') {
            return back()->with('status', 'This invoice has already been paid.');
        }

        $hasPendingPayment = $billing->payments()
            ->where('status', 'Pending')
            ->exists();

        if ($hasPendingPayment) {
            return back()->with('status', 'A payment for this invoice is already waiting for admin verification.');
        }

        $data = $request->validate([
            'method' => ['required', 'string', Rule::in(self::PAYMENT_METHODS)],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'proof_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('payment-proofs', 'public');
        }

        Payment::create([
            'billing_id' => $billing->id,
            'user_id' => $request->user()->id,
            'amount' => $billing->balance_due > 0 ? $billing->balance_due : $billing->amount,
            'method' => $data['method'],
            'reference_number' => $data['reference_number'] ?? null,
            'proof_image' => $proofPath,
            'status' => 'Pending',
        ]);

        $billing->update([
            'status' => 'Processing',
            'payment_method' => $data['method'],
            'payment_reference' => $data['reference_number'] ?? null,
        ]);

        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'warning',
            'title' => 'Payment needs verification',
            'body' => ($request->user()->name ?? 'A patient').' submitted a payment for invoice '.$billing->invoice_number.'.',
            'action_url' => route('admin.billing.index', ['payment_status' => 'Pending']),
        ]);

        return back()->with('status', 'Payment submitted. Admin will verify it shortly.');
    }
}
