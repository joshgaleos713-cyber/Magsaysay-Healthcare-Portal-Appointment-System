@extends('layouts.app')

@section('content')
<section class="min-h-screen bg-slate-100 px-4 py-10">
    <div class="mx-auto grid min-h-[78vh] max-w-6xl items-center gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="hidden lg:block">
            <div class="max-w-xl">
                <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 ring-1 ring-blue-200">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    Clinic Administration
                </div>

                <h1 class="text-4xl font-bold tracking-tight text-slate-950">
                    Administrative control center.
                </h1>
                <p class="mt-4 text-base leading-7 text-slate-600">
                    Access comprehensive clinic management tools, patient records, appointment scheduling, reports, and administrative oversight.
                </p>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-900">Full Access</p>
                        <p class="mt-1 text-sm text-slate-500">Complete system administration and oversight.</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V8a4 4 0 00-8 0v3" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-900">Secure Portal</p>
                        <p class="mt-1 text-sm text-slate-500">Encrypted access with audit logging.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto w-full max-w-md">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                <div class="border-b border-slate-200 bg-gradient-to-r from-green-800 to-emerald-700 p-6 text-white">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm0 2c-3.866 0-7 2.015-7 4.5V19h14v-1.5c0-2.485-3.134-4.5-7-4.5z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold">Admin Sign In</h2>
                    <p class="mt-1 text-sm text-green-50">Use your admin username or email.</p>
                </div>

                <div class="p-6 sm:p-8">
                    @if($errors->any())
                        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                </svg>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5" id="adminLoginForm" novalidate>
                        @csrf

                        <div>
                            <label for="adminLogin" class="mb-1.5 block text-sm font-semibold text-slate-700">
                                Username or Email
                            </label>
                            <div class="group flex items-center gap-3 rounded-xl border border-slate-300 bg-white px-3 transition focus-within:border-green-600 focus-within:ring-4 focus-within:ring-green-100">
                                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm4 0a8 8 0 11-16 0 8 8 0 0116 0zm-4 0v1.5a2.5 2.5 0 005 0V12" />
                                </svg>
                                <input
                                    id="adminLogin"
                                    name="login"
                                    value="{{ old('login') }}"
                                    class="w-full border-0 px-1 py-3 text-sm outline-none focus:ring-0"
                                    placeholder="admin@example.com"
                                    autocomplete="username"
                                    required
                                    autofocus
                                />
                            </div>
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <label for="passwordInput" class="block text-sm font-semibold text-slate-700">
                                    Password
                                </label>
                                <span class="text-xs font-medium text-slate-400">Case sensitive</span>
                            </div>
                            <div class="group flex items-center gap-3 rounded-xl border border-slate-300 bg-white px-3 transition focus-within:border-green-600 focus-within:ring-4 focus-within:ring-green-100">
                                <svg class="h-5 w-5 text-slate-400 group-focus-within:text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V8a4 4 0 00-8 0v3" />
                                </svg>
                                <input
                                    name="password"
                                    id="passwordInput"
                                    type="password"
                                    class="w-full border-0 px-1 py-3 text-sm outline-none focus:ring-0"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                />
                                <button
                                    type="button"
                                    onclick="togglePassword(this)"
                                    class="rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-green-700"
                                    aria-label="Show password"
                                >
                                    <svg class="h-5 w-5 password-show-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S3.732 16.057 2.458 12z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg class="hidden h-5 w-5 password-hide-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.58 10.58A2 2 0 0012 14a2 2 0 001.42-.58M9.88 5.08A9.8 9.8 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.99 9.99 0 01-2.04 3.33M6.11 6.11A9.97 9.97 0 002.458 12c.61 1.944 1.8 3.61 3.34 4.82A9.94 9.94 0 0012 19c.72 0 1.42-.08 2.09-.23" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <label class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3 py-3 text-sm">
                            <span class="flex items-center gap-2 font-medium text-slate-700">
                                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                                Keep me signed in
                            </span>
                            <span class="text-xs text-slate-400">Trusted device only</span>
                        </label>

                        <button
                            type="submit"
                            id="loginButton"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-700 px-4 py-3 font-semibold text-white shadow-lg shadow-green-700/20 transition duration-200 hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-75"
                        >
                            <span>Sign in as Admin</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs text-slate-500">
                        For admin users only. Unauthorized access is not permitted.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function togglePassword(button) {
        const input = document.getElementById('passwordInput');
        const showIcon = button.querySelector('.password-show-icon');
        const hideIcon = button.querySelector('.password-hide-icon');

        if (!input || !button) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        showIcon.classList.toggle('hidden', isHidden);
        hideIcon.classList.toggle('hidden', !isHidden);
    }

    document.getElementById('adminLoginForm').addEventListener('submit', function () {
        const button = document.getElementById('loginButton');
        button.disabled = true;
        button.innerHTML = '<svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg><span>Signing in...</span>';
    });
</script>
@endsection
