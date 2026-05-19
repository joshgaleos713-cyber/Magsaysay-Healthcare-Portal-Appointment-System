<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function markTaken(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $key = 'user.'.$request->user()->id.'.medication_taken';
        $taken = session($key, []);
        $taken[] = ['name' => $request->input('name'), 'at' => now()->toDateTimeString()];
        session([$key => $taken]);

        return redirect()->route('dashboard')->with('status', 'Medication marked as taken');
    }
}
