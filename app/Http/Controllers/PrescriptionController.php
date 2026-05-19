<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $prescriptions = Prescription::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function requestRefill(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $user = $request->user();

        $prescription = Prescription::query()
            ->where('id', $request->integer('id'))
            ->where('user_id', $user->id)
            ->first();

        if (! $prescription) {
            return redirect()->route('prescriptions.index')->with('status', 'Prescription not found.');
        }

        if (($prescription->refill_status ?? 'None') === 'Pending') {
            return redirect()->route('prescriptions.index')->with('status', 'A refill request for this prescription is already pending.');
        }

        if (($prescription->status ?? 'Active') === 'Completed') {
            return redirect()->route('prescriptions.index')->with('status', 'This prescription is completed and cannot be refilled.');
        }

        if (! $prescription->refill_available || (int) $prescription->refill_count <= 0) {
            return redirect()->route('prescriptions.index')->with('status', 'Refill is not available for this prescription.');
        }

        $prescription->refill_status = 'Pending';
        $prescription->refill_requested_at = now();
        $prescription->save();

        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'warning',
            'title' => 'Refill request pending',
            'body' => ($user->name ?? 'A patient').' requested a refill for '.($prescription->name ?? 'a prescription').'.',
            'action_url' => route('admin.prescriptions.index', ['refill_status' => 'Pending']),
        ]);

        return redirect()->route('prescriptions.index')->with('status', 'Refill requested successfully.');
    }

    public function markTaken(Request $request, Prescription $prescription)
    {
        if ((int) $prescription->user_id !== (int) $request->user()->id) {
            abort(403);
        }

        if (($prescription->status ?? 'Active') === 'Completed') {
            return redirect()->route('prescriptions.index')->with('status', 'Completed prescriptions cannot be marked as taken.');
        }

        $prescription->last_taken_at = now();
        $prescription->taken_count = (int) $prescription->taken_count + 1;
        $prescription->save();

        return redirect()->route('prescriptions.index')->with('status', ($prescription->name ?? 'Medication').' marked as taken.');
    }
}
