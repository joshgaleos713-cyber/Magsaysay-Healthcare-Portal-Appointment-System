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
                            Your health portal, simplified.
                        </h1>

                        <p class="mt-5 max-w-md text-sm leading-7 text-white/80">
                            Sign in to manage appointments, view records, receive notifications, and stay connected with your healthcare team.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-2xl bg-white/15 p-5 ring-1 ring-white/20 backdrop-blur">
                            <p class="text-2xl font-black">Secure</p>
                            <p class="mt-1 text-sm text-white/70">Protected access</p>
                        </div>

                        <div class="rounded-2xl bg-white/15 p-5 ring-1 ring-white/20 backdrop-blur">
                            <p class="text-2xl font-black">Easy</p>
                            <p class="mt-1 text-sm text-white/70">Patient dashboard</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Login Panel --}}
            <div class="flex items-center justify-center px-4 py-8 sm:px-10 sm:py-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 shadow-sm ring-1 ring-emerald-100">
                            <img src="{{ asset('imgs/logo.png') }}" alt="Magsaysay Healthcare" class="h-11 w-11 object-contain">
                        </div>

                        <h2 class="text-3xl font-black tracking-tight text-slate-950">
                            Welcome Back
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Sign in to continue to your patient portal.
                        </p>
                    </div>

                    @if($errors->any())
                        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" class="space-y-5" id="loginForm">
                        @csrf

                        <div>
                            <label for="login" class="mb-2 block text-sm font-bold text-slate-700">
                                Email or Username
                            </label>

                            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-100">
                                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm4 0a8 8 0 11-16 0 8 8 0 0116 0z" />
                                </svg>

                                <input
                                    id="login"
                                    name="login"
                                    value="{{ old('login') }}"
                                    type="text"
                                    placeholder="you@example.com"
                                    autocomplete="username"
                                    required
                                    class="w-full border-0 bg-transparent py-4 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:ring-0"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-bold text-slate-700">
                                Password
                            </label>

                            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 transition focus-within:border-emerald-500 focus-within:bg-white focus-within:ring-4 focus-within:ring-emerald-100">
                                <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V8a4 4 0 00-8 0v3" />
                                </svg>

                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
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

                        <div class="flex flex-col gap-3 text-sm sm:flex-row sm:items-center sm:justify-between">
                            <label class="inline-flex items-center gap-2 font-medium text-slate-600">
                                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                Remember me
                            </label>

                            <a href="#" class="font-bold text-green-700 hover:text-green-800 hover:underline">
                                Forgot password?
                            </a>
                        </div>

                        <button
                            type="submit"
                            id="loginButton"
                            class="w-full rounded-2xl bg-green-700 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0 disabled:cursor-not-allowed disabled:opacity-75"
                        >
                            Sign in
                        </button>
                    </form>

                    <p class="mt-8 text-center text-sm text-slate-600">
                        Don’t have an account?
                        <a href="{{ route('register') }}" class="font-bold text-green-700 hover:text-green-800">
                            Sign up
                        </a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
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

    document.getElementById('loginForm').addEventListener('submit', function () {
        const button = document.getElementById('loginButton');

        if (!button) return;

        button.disabled = true;
        button.innerHTML = `
            <span class="inline-flex items-center justify-center gap-2">
                <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                </svg>
                Signing in...
            </span>
        `;
    });
</script>
@endsection
