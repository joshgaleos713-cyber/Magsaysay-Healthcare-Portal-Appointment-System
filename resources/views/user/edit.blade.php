@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50/50 via-white to-emerald-50/30 py-6 sm:py-10">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <!-- Back Navigation -->
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-green-700 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Dashboard
            </a>
        </div>

        <!-- Main Container -->
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/50">
            <!-- Header -->
            <div class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-r from-green-800 via-green-700 to-emerald-600 px-6 py-8 sm:px-10">
                <!-- Decorative Elements -->
                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-8 left-20 h-24 w-24 rounded-full bg-emerald-400/20 blur-xl"></div>
                
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 backdrop-blur-sm shadow-inner">
                            @if($user->avatar_url ?? false)
                                <img src="{{ $user->avatar_url }}" alt="Avatar" class="h-12 w-12 rounded-xl object-cover">
                            @else
                                <span class="text-2xl font-bold text-white">
                                    {{ strtoupper(substr($user->first_name ?? 'U', 0, 1)) }}
                                </span>
                            @endif
                        </div>
                        <div class="text-white">
                            <h1 class="text-2xl font-bold sm:text-3xl">Profile Settings</h1>
                            <p class="mt-1 text-sm text-green-100">Manage your personal information and account security</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-white/10 backdrop-blur-sm px-4 py-1.5 text-xs font-medium text-white">
                            {{ $user->email ?? 'user@email.com' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-8 sm:px-10">
                <!-- Status Messages -->
                @if(session('status'))
                    <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 animate-fade-in">
                        <svg class="h-5 w-5 flex-shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium text-emerald-700">{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm font-semibold text-red-800">Please fix the following errors:</p>
                        </div>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-sm text-red-700">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-10">
                    @csrf

                    <!-- Personal Information Section -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                                <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">Personal Information</h2>
                                <p class="text-sm text-slate-500">Update your legal name and contact details.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <!-- First Name -->
                            <div class="space-y-2">
                                <label for="first_name" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    First Name
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        id="first_name"
                                        name="first_name" 
                                        value="{{ old('first_name', $user->first_name) }}" 
                                        type="text" 
                                        required
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                        placeholder="Enter first name"
                                    >
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Middle Name -->
                            <div class="space-y-2">
                                <label for="middle_name" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    Middle Name
                                    <span class="text-xs text-slate-400">(Optional)</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        id="middle_name"
                                        name="middle_name" 
                                        value="{{ old('middle_name', $user->middle_name) }}" 
                                        type="text" 
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                        placeholder="Enter middle name"
                                    >
                                </div>
                            </div>

                            <!-- Last Name -->
                            <div class="space-y-2">
                                <label for="last_name" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    Last Name
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        id="last_name"
                                        name="last_name" 
                                        value="{{ old('last_name', $user->last_name) }}" 
                                        type="text" 
                                        required
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                        placeholder="Enter last name"
                                    >
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Suffix -->
                            <div class="space-y-2">
                                <label for="suffix" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    Suffix
                                    <span class="text-xs text-slate-400">(Optional)</span>
                                </label>
                                <div class="relative">
                                    <select 
                                        id="suffix"
                                        name="suffix" 
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 appearance-none cursor-pointer"
                                    >
                                        <option value="" {{ old('suffix', $user->suffix) == '' ? 'selected' : '' }}>None</option>
                                        <option value="Jr." {{ old('suffix', $user->suffix) == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                        <option value="Sr." {{ old('suffix', $user->suffix) == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                        <option value="II" {{ old('suffix', $user->suffix) == 'II' ? 'selected' : '' }}>II</option>
                                        <option value="III" {{ old('suffix', $user->suffix) == 'III' ? 'selected' : '' }}>III</option>
                                        <option value="IV" {{ old('suffix', $user->suffix) == 'IV' ? 'selected' : '' }}>IV</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information Section -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                                <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">Account Information</h2>
                                <p class="text-sm text-slate-500">Update email, username or change your password.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <!-- Email -->
                            <div class="sm:col-span-2 space-y-2">
                                <label for="email" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Email Address
                                    <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    id="email"
                                    name="email" 
                                    value="{{ old('email', $user->email) }}" 
                                    type="email" 
                                    required
                                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                    placeholder="your@email.com"
                                >
                            </div>

                            <!-- Username -->
                            <div class="space-y-2">
                                <label for="username" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Username
                                    <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    id="username"
                                    name="username" 
                                    value="{{ old('username', $user->username) }}" 
                                    type="tel"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    required
                                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                    placeholder="Choose a username"
                                >
                            </div>

                            <!-- Phone -->
                            <div class="space-y-2">
                                <label for="phone" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    Phone Number
                                </label>
                                <input 
                                    id="phone"
                                    name="phone" 
                                    value="{{ old('phone', $user->phone) }}" 
                                    type="text" 
                                    class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                    placeholder="09XXXXXXXXX"
                                >
                            </div>

                            <!-- Password Section Divider -->
                            <div class="sm:col-span-2 mt-4 mb-2">
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-slate-200"></div>
                                    </div>
                                    <div class="relative flex justify-center">
                                        <span class="bg-slate-50 px-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                            Change Password
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="space-y-2">
                                <label for="password" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    New Password
                                    <span class="text-xs font-normal text-slate-400">(leave blank to keep current)</span>
                                </label>
                                <div class="relative">
                                    <input 
                                        id="password"
                                        name="password" 
                                        type="password" 
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                        placeholder="Enter new password"
                                    >
                                    <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" data-target="password">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                                <p class="text-xs text-slate-400">Minimum 8 characters, include numbers and symbols</p>
                            </div>

                            <!-- Confirm Password -->
                            <div class="space-y-2">
                                <label for="password_confirmation" class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Confirm New Password
                                </label>
                                <div class="relative">
                                    <input 
                                        id="password_confirmation"
                                        name="password_confirmation" 
                                        type="password" 
                                        class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100 placeholder:text-slate-400"
                                        placeholder="Confirm new password"
                                    >
                                    <button type="button" class="toggle-password absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" data-target="password_confirmation">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medical Profile Section -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-6 sm:p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                                <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-800">Medical Profile</h2>
                                <p class="text-sm text-slate-500">Keep key health information updated for clinic staff.</p>
                            </div>
                        </div>

                        @php
                            $allergyOptions = ['No known allergies', 'Penicillin', 'Amoxicillin', 'Aspirin', 'Ibuprofen', 'Seafood', 'Peanuts', 'Eggs', 'Latex', 'Dust', 'Pollen'];
                            $medicationOptions = ['None', 'Maintenance medicine', 'Metformin', 'Amlodipine', 'Losartan', 'Atorvastatin', 'Salbutamol inhaler', 'Insulin', 'Paracetamol as needed'];
                            $conditionOptions = ['None', 'Hypertension', 'Diabetes', 'Asthma', 'Heart disease', 'Kidney disease', 'Thyroid disorder', 'High cholesterol', 'Migraine'];
                            $historyOptions = ['No major medical history', 'Previous surgery', 'Previous hospitalization', 'COVID-19 history', 'High blood pressure episode', 'Allergic reaction history', 'Fracture/injury history'];
                        @endphp

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="space-y-2">
                                <label for="blood_type" class="text-sm font-medium text-slate-700">Blood Type</label>
                                <select id="blood_type" name="blood_type" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100">
                                    <option value="">Not specified</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bloodType)
                                        <option value="{{ $bloodType }}" {{ old('blood_type', $user->blood_type) === $bloodType ? 'selected' : '' }}>{{ $bloodType }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="emergency_contact_name" class="text-sm font-medium text-slate-700">Emergency Contact Name</label>
                                <input id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}" type="text" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="Full name">
                            </div>

                            <div class="space-y-2">
                                <label for="emergency_contact_phone" class="text-sm font-medium text-slate-700">Emergency Contact Phone</label>
                                <input id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}" type="tel" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="09XXXXXXXXX">
                            </div>

                            <div class="space-y-2">
                                <label for="allergies" class="text-sm font-medium text-slate-700">Allergies</label>
                                <div class="flex gap-2">
                                    <select class="medical-select min-w-0 flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" data-target="allergies">
                                        <option value="">Choose common allergy</option>
                                        @foreach($allergyOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="add-medical-select rounded-2xl bg-green-700 px-4 py-3 text-sm font-semibold text-white hover:bg-green-800" data-target="allergies">Add</button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['No known allergies', 'Penicillin', 'Seafood', 'Dust'] as $option)
                                        <button type="button" class="medical-preset rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-green-300 hover:bg-green-50" data-target="allergies" data-value="{{ $option }}">{{ $option }}</button>
                                    @endforeach
                                </div>
                                <textarea id="allergies" name="allergies" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="Selected allergies will appear here. You can still type custom notes.">{{ old('allergies', $user->allergies) }}</textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="current_medications" class="text-sm font-medium text-slate-700">Current Medications</label>
                                <div class="flex gap-2">
                                    <select class="medical-select min-w-0 flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" data-target="current_medications">
                                        <option value="">Choose common medicine</option>
                                        @foreach($medicationOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="add-medical-select rounded-2xl bg-green-700 px-4 py-3 text-sm font-semibold text-white hover:bg-green-800" data-target="current_medications">Add</button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['None', 'Maintenance medicine', 'Amlodipine', 'Metformin'] as $option)
                                        <button type="button" class="medical-preset rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-green-300 hover:bg-green-50" data-target="current_medications" data-value="{{ $option }}">{{ $option }}</button>
                                    @endforeach
                                </div>
                                <textarea id="current_medications" name="current_medications" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="Selected medicines will appear here. Add dosage or notes if needed.">{{ old('current_medications', $user->current_medications) }}</textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="chronic_conditions" class="text-sm font-medium text-slate-700">Chronic Conditions</label>
                                <div class="flex gap-2">
                                    <select class="medical-select min-w-0 flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" data-target="chronic_conditions">
                                        <option value="">Choose condition</option>
                                        @foreach($conditionOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="add-medical-select rounded-2xl bg-green-700 px-4 py-3 text-sm font-semibold text-white hover:bg-green-800" data-target="chronic_conditions">Add</button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['None', 'Hypertension', 'Diabetes', 'Asthma'] as $option)
                                        <button type="button" class="medical-preset rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-green-300 hover:bg-green-50" data-target="chronic_conditions" data-value="{{ $option }}">{{ $option }}</button>
                                    @endforeach
                                </div>
                                <textarea id="chronic_conditions" name="chronic_conditions" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="Selected conditions will appear here. You can still type custom notes.">{{ old('chronic_conditions', $user->chronic_conditions) }}</textarea>
                            </div>

                            <div class="space-y-2 sm:col-span-2">
                                <label for="medical_history" class="text-sm font-medium text-slate-700">Medical History</label>
                                <div class="grid gap-2 sm:grid-cols-[1fr_auto]">
                                    <select class="medical-select rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" data-target="medical_history">
                                        <option value="">Choose common history note</option>
                                        @foreach($historyOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" class="add-medical-select rounded-2xl bg-green-700 px-4 py-3 text-sm font-semibold text-white hover:bg-green-800" data-target="medical_history">Add</button>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(['No major medical history', 'Previous surgery', 'Previous hospitalization'] as $option)
                                        <button type="button" class="medical-preset rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-green-300 hover:bg-green-50" data-target="medical_history" data-value="{{ $option }}">{{ $option }}</button>
                                    @endforeach
                                </div>
                                <textarea id="medical_history" name="medical_history" rows="4" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition-all focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-100" placeholder="Selected history notes will appear here. Add dates/details if needed.">{{ old('medical_history', $user->medical_history) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col-reverse gap-4 sm:flex-row sm:items-center sm:justify-between border-t border-slate-200 pt-6">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-300 px-6 py-3 text-sm font-medium text-slate-700 transition-all hover:bg-slate-50 hover:border-slate-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </a>

                        <div class="flex gap-3">
                            <button type="reset" 
                                    class="rounded-2xl border border-slate-300 px-6 py-3 text-sm font-medium text-slate-700 transition-all hover:bg-slate-50 hover:border-slate-400">
                                Reset Form
                            </button>
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-green-700 to-green-600 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-green-700/20 transition-all hover:from-green-800 hover:to-green-700 hover:shadow-xl hover:shadow-green-700/30 active:scale-95">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Account Security Tips -->
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                        <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Strong Password</p>
                        <p class="text-xs text-slate-500">Use a mix of letters, numbers, and symbols</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100">
                        <svg class="h-5 w-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Valid Email</p>
                        <p class="text-xs text-slate-500">Ensure your email is active for notifications</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100">
                        <svg class="h-5 w-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Account Security</p>
                        <p class="text-xs text-slate-500">Change password regularly for safety</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Password visibility toggle
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const icon = this.querySelector('svg');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        });
    });

    // Form submission confirmation
    const form = document.querySelector('form');
    form.addEventListener('submit', function (e) {
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        
        if (password || passwordConfirm) {
            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Passwords do not match!');
                return;
            }
            
            if (password.length > 0 && password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long!');
                return;
            }
        }
    });

    // Auto-resize textareas if any
    document.querySelectorAll('textarea').forEach(textarea => {
        textarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });

    document.querySelectorAll('.medical-preset').forEach(button => {
        button.addEventListener('click', function () {
            appendMedicalValue(this.dataset.target, this.dataset.value);
        });
    });

    document.querySelectorAll('.add-medical-select').forEach(button => {
        button.addEventListener('click', function () {
            const select = document.querySelector(`.medical-select[data-target="${this.dataset.target}"]`);
            if (!select || !select.value) return;

            appendMedicalValue(this.dataset.target, select.value);
            select.value = '';
        });
    });

    function appendMedicalValue(targetId, value) {
        const textarea = document.getElementById(targetId);
        if (!textarea || !value) return;

        const current = textarea.value
            .split(/\r?\n|,/)
            .map(item => item.trim())
            .filter(Boolean);

        if (!current.some(item => item.toLowerCase() === value.toLowerCase())) {
            current.push(value);
        }

        textarea.value = current.join(', ');
        textarea.dispatchEvent(new Event('input'));
        textarea.focus();
    }
});
</script>
@endsection
