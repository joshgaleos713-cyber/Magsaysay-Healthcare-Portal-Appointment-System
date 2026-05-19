<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('user.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'username' => 'nullable|string|unique:users,username,'.$user->id,
            'phone' => ['nullable', 'regex:/^[0-9]+$/', 'max:25'],
            'blood_type' => 'nullable|string|max:10',
            'allergies' => 'nullable|string|max:2000',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => ['nullable', 'regex:/^[0-9]+$/', 'max:40'],
            'current_medications' => 'nullable|string|max:2000',
            'medical_history' => 'nullable|string|max:4000',
            'chronic_conditions' => 'nullable|string|max:2000',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->first_name = $data['first_name'];
        $user->middle_name = $data['middle_name'] ?? null;
        $user->last_name = $data['last_name'];
        $user->suffix = $data['suffix'] ?? null;
        $user->name = trim($data['first_name'].' '.$data['last_name']);
        $user->email = $data['email'];
        $user->username = $data['username'] ?? null;
        $user->phone = $data['phone'] ?? null;
        $user->blood_type = $data['blood_type'] ?? null;
        $user->allergies = $data['allergies'] ?? null;
        $user->emergency_contact_name = $data['emergency_contact_name'] ?? null;
        $user->emergency_contact_phone = $data['emergency_contact_phone'] ?? null;
        $user->current_medications = $data['current_medications'] ?? null;
        $user->medical_history = $data['medical_history'] ?? null;
        $user->chronic_conditions = $data['chronic_conditions'] ?? null;

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with('status', 'Profile updated');
    }
}
