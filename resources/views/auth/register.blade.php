@extends('layouts.app')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-green-50 via-white to-green-100 px-3 py-6 sm:px-4 sm:py-10">
    <div class="mx-auto flex min-h-[calc(100vh-9rem)] max-w-6xl items-center justify-center">
        <div class="grid w-full overflow-hidden rounded-3xl bg-white shadow-2xl sm:rounded-[2rem] lg:grid-cols-[1.05fr_0.95fr]">

            {{-- Left Panel --}}
            <div class="relative hidden overflow-hidden bg-gradient-to-br from-green-900 via-green-800 to-green-600 p-10 text-white lg:block">
                <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-24 -right-20 h-80 w-80 rounded-full bg-green-300/20 blur-3xl"></div>

                <div class="relative z-10 flex h-full flex-col justify-between">
                    <div>
                        <div class="mb-8 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/20">
                            <span class="h-2 w-2 rounded-full bg-emerald-200"></span>
                            Magsaysay Healthcare
                        </div>

                        <h1 class="max-w-lg text-5xl font-black leading-tight">
                            Join our healthcare community.
                        </h1>

                        <p class="mt-5 max-w-md text-sm leading-7 text-white/80">
                            Create your portal account to access personalized healthcare services, manage appointments, and stay connected with our team.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-white/15 p-5 ring-1 ring-white/20 backdrop-blur">
                            <p class="text-2xl font-black">Secure</p>
                            <p class="mt-1 text-sm text-white/70">Patient portal access</p>
                        </div>

                        <div class="rounded-2xl bg-white/15 p-5 ring-1 ring-white/20 backdrop-blur">
                            <p class="text-2xl font-black">Easy</p>
                            <p class="mt-1 text-sm text-white/70">Account management</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Registration Panel --}}
            <div class="flex items-center justify-center px-4 py-8 sm:px-10 sm:py-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 shadow-sm ring-1 ring-emerald-100">
                            <img src="{{ asset('imgs/logo.png') }}" alt="Magsaysay Healthcare" class="h-11 w-11 object-contain">
                        </div>

                        <h2 class="text-3xl font-black tracking-tight text-slate-950">
                            Create Account
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Join the portal to manage your healthcare needs.
                        </p>
                    </div>

                    @if($errors->any())
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Progress Indicator -->
                    <div class="mb-8">
                        <div class="flex items-center justify-center space-x-4">
                            <div class="flex items-center">
                                <div id="step1-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-green-600 text-sm font-bold text-white">1</div>
                                <span class="ml-2 text-sm font-medium text-slate-700">Details</span>
                            </div>
                            <div class="h-px w-8 bg-slate-300"></div>
                            <div class="flex items-center">
                                <div id="step2-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-300 text-sm font-bold text-slate-600">2</div>
                                <span class="ml-2 text-sm font-medium text-slate-600">Review</span>
                            </div>
                            <div class="h-px w-8 bg-slate-300"></div>
                            <div class="flex items-center">
                                <div id="step3-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-300 text-sm font-bold text-slate-600">3</div>
                                <span class="ml-2 text-sm font-medium text-slate-600">Confirmation</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('register.post') }}" class="space-y-5" id="registerForm">
                        @csrf

                        <!-- Step 1: Details -->
                        <div id="step1" class="step">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">First Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" required placeholder="First name"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">Middle Name</label>
                                    <input type="text" name="middle_name" value="{{ old('middle_name') }}" placeholder="Optional"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" required placeholder="Last name"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                                </div>

                                <div>
                                    <label class="mb-2 block text-sm font-bold text-slate-700">Suffix</label>
                                    <select name="suffix"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                                        <option value="">None</option>
                                        <option value="Jr." {{ old('suffix') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                        <option value="Sr." {{ old('suffix') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                        <option value="II" {{ old('suffix') == 'II' ? 'selected' : '' }}>II</option>
                                        <option value="III" {{ old('suffix') == 'III' ? 'selected' : '' }}>III</option>
                                        <option value="IV" {{ old('suffix') == 'IV' ? 'selected' : '' }}>IV</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Username <span class="text-slate-400">(Optional)</span></label>
                                <input type="text" name="username" value="{{ old('username') }}" placeholder="Choose username"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Phone Number <span class="text-slate-400">(Optional)</span></label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="09XXXXXXXXX" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white focus:ring-4 focus:ring-green-100">
                            </div>
                        </div>

                        <!-- Step 2: Review -->
                        <div id="step2" class="step hidden">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                                <h3 class="mb-4 text-lg font-bold text-slate-900">Review Your Information</h3>
                                <div class="space-y-3 text-sm">
                                    <div><strong>Full Name:</strong> <span id="review-name">-</span></div>
                                    <div><strong>Email:</strong> <span id="review-email">-</span></div>
                                    <div><strong>Username:</strong> <span id="review-username">-</span></div>
                                    <div><strong>Phone:</strong> <span id="review-phone">-</span></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div id="step3" class="step hidden">
                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Password</label>
                                <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-green-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-green-100">
                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        placeholder="Create password"
                                        autocomplete="new-password"
                                        required
                                        class="w-full border-0 bg-transparent py-4 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0"
                                    >

                                    <button
                                        type="button"
                                        onclick="togglePassword('password', this)"
                                        class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-200 hover:text-emerald-700"
                                        aria-label="Show password"
                                    >
                                        <svg class="h-5 w-5 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>

                                        <svg class="hidden h-5 w-5 eye-closed" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3l18 18M10.58 10.58A2 2 0 0012 14a2 2 0 001.42-.58M9.88 5.08A9.8 9.8 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.99 9.99 0 01-2.04 3.33M6.11 6.11A9.97 9.97 0 002.458 12c.61 1.944 1.8 3.61 3.34 4.82A9.94 9.94 0 0012 19c.72 0 1.42-.08 2.09-.23" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">Confirm Password</label>
                                <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-green-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-green-100">
                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        placeholder="Confirm password"
                                        autocomplete="new-password"
                                        required
                                        class="w-full border-0 bg-transparent py-4 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0"
                                    >

                                    <button
                                        type="button"
                                        onclick="togglePassword('password_confirmation', this)"
                                        class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-200 hover:text-emerald-700"
                                        aria-label="Show password"
                                    >
                                        <svg class="h-5 w-5 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>

                                        <svg class="hidden h-5 w-5 eye-closed" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3l18 18M10.58 10.58A2 2 0 0012 14a2 2 0 001.42-.58M9.88 5.08A9.8 9.8 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.99 9.99 0 01-2.04 3.33M6.11 6.11A9.97 9.97 0 002.458 12c.61 1.944 1.8 3.61 3.34 4.82A9.94 9.94 0 0012 19c.72 0 1.42-.08 2.09-.23" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between">
                            <button type="button" id="prevBtn" class="hidden rounded-2xl bg-slate-300 px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-400" onclick="prevStep()">
                                Previous
                            </button>
                            <button type="button" id="nextBtn" class="rounded-2xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0" onclick="nextStep()">
                                Next
                            </button>
                            <button type="submit" id="submitBtn" class="hidden rounded-2xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0">
                                Create Account
                            </button>
                        </div>

                        <p class="text-center text-sm text-slate-600">
                            Already have an account?
                            <a href="{{ route('login') }}" class="font-bold text-green-700 hover:text-green-800">
                                Sign in
                            </a>
                        </p>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    let currentStep = 1;
    const totalSteps = 3;

    function showStep(step) {
        // Hide all steps
        document.querySelectorAll('.step').forEach(s => s.classList.add('hidden'));
        // Show current step
        document.getElementById('step' + step).classList.remove('hidden');

        // Update progress indicators
        for (let i = 1; i <= totalSteps; i++) {
            const indicator = document.getElementById('step' + i + '-indicator');
            const label = indicator.nextElementSibling;
            if (i <= step) {
                indicator.classList.remove('bg-slate-300', 'text-slate-600');
                indicator.classList.add('bg-green-600', 'text-white');
                label.classList.remove('text-slate-600');
                label.classList.add('text-slate-700');
            } else {
                indicator.classList.remove('bg-green-600', 'text-white');
                indicator.classList.add('bg-slate-300', 'text-slate-600');
                label.classList.remove('text-slate-700');
                label.classList.add('text-slate-600');
            }
        }

        // Update buttons
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        prevBtn.classList.toggle('hidden', step === 1);
        nextBtn.classList.toggle('hidden', step === totalSteps);
        submitBtn.classList.toggle('hidden', step !== totalSteps);
    }

    function nextStep() {
        if (currentStep < totalSteps) {
            if (currentStep === 1) {
                // Validate step 1
                const requiredFields = ['first_name', 'last_name', 'email'];
                let isValid = true;
                requiredFields.forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (!input.value.trim()) {
                        input.classList.add('border-red-300');
                        isValid = false;
                    } else {
                        input.classList.remove('border-red-300');
                    }
                });

                if (!isValid) {
                    alert('Please fill in all required fields.');
                    return;
                }

                // Populate review step
                const firstName = document.querySelector('[name="first_name"]').value;
                const middleName = document.querySelector('[name="middle_name"]').value;
                const lastName = document.querySelector('[name="last_name"]').value;
                const suffix = document.querySelector('[name="suffix"]').value;

                let fullName = `${firstName} ${lastName}`;
                if (middleName) fullName = `${firstName} ${middleName} ${lastName}`;
                if (suffix) fullName += ` ${suffix}`;

                document.getElementById('review-name').textContent = fullName;
                document.getElementById('review-email').textContent = document.querySelector('[name="email"]').value;
                document.getElementById('review-username').textContent = document.querySelector('[name="username"]').value || 'Not provided';
                document.getElementById('review-phone').textContent = document.querySelector('[name="phone"]').value || 'Not provided';
            }

            currentStep++;
            showStep(currentStep);
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
        }
    }

    // Initialize
    showStep(currentStep);

    function togglePassword(fieldId, button) {
        const input = document.getElementById(fieldId);
        const eyeOpen = button.querySelector('.eye-open');
        const eyeClosed = button.querySelector('.eye-closed');

        if (!input || !button || !eyeOpen || !eyeClosed) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        eyeOpen.classList.toggle('hidden', isHidden);
        eyeClosed.classList.toggle('hidden', !isHidden);
    }
</script>
@endsection
