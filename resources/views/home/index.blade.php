@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="relative overflow-hidden bg-gradient-to-br from-green-900 via-green-800 to-green-600 text-white">
    <div class="absolute inset-0">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,white,transparent_35%),radial-gradient(circle_at_bottom_left,white,transparent_25%)]"></div>
        <div class="absolute top-20 left-10 h-64 w-64 rounded-full bg-white/5 blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-20 h-96 w-96 rounded-full bg-green-400/10 blur-3xl animate-pulse"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
        <div class="grid items-center gap-12 lg:grid-cols-2">

            <!-- Left Content -->
            <div class="reveal reveal-left">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-4 py-1.5 text-sm font-medium text-green-100 backdrop-blur-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-green-300"></span>
                    </span>
                    Now accepting online appointments
                </div>

                <h1 class="mt-6 max-w-4xl text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                    Magsaysay Healthcare Portal
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-7 text-green-100 sm:text-lg reveal delay-1">
                    A simple online access point for patients to request appointments, review available services, connect with clinic staff, and manage healthcare updates in one place.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center lg:justify-start reveal delay-2">
                    <a
                        href="{{ route('appointment') }}"
                        class="group inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3 text-sm font-semibold text-green-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-green-50"
                    >
                        Book Appointment
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>

                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/5 px-6 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/10"
                    >
                        Login Portal
                    </a>
                    @auth
                        <a
                            href="{{ route('messages.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/5 px-6 py-3 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/10"
                        >
                            Message Admin
                        </a>
                    @endauth
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-6 text-sm text-green-100/90 reveal delay-3">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Doctor-led care</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>Online appointment requests</span>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="reveal reveal-right delay-2 flex justify-center lg:justify-end">
                <div class="relative w-full max-w-lg">
                    <div class="absolute -inset-1 rounded-[2rem] bg-gradient-to-r from-green-400/20 to-white/20 blur-sm"></div>

                    <div class="relative w-full rounded-3xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur-md sm:p-8">
                        <div class="flex flex-col items-center text-center">
                            <div class="relative">
                                <div class="absolute inset-0 rounded-full bg-white/20 blur-xl"></div>
                                <img
                                    src="{{ asset('imgs/logo.png') }}"
                                    alt="Magsaysay Healthcare Logo"
                                    class="relative h-28 w-28 object-contain sm:h-32 sm:w-32 md:h-40 md:w-40 lg:h-48 lg:w-48 xl:h-56 xl:w-56"
                                >
                            </div>

                            <h2 class="mt-5 text-2xl font-bold text-white sm:text-3xl">
                                Magsaysay Healthcare Portal
                            </h2>

                            <p class="mt-3 max-w-md text-sm leading-6 text-green-100 sm:text-base">
                                Use this site to understand what the clinic offers, choose your next step, and sign in when you need patient-only tools.
                            </p>

                            <div class="mt-6 grid w-full gap-3 text-left sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/15 bg-white/10 p-4">
                                    <p class="text-sm font-semibold text-white">For patients</p>
                                    <p class="mt-1 text-xs leading-5 text-green-100">Book visits, view records, prescriptions, and messages after login.</p>
                                </div>
                                <div class="rounded-2xl border border-white/15 bg-white/10 p-4">
                                    <p class="text-sm font-semibold text-white">For visitors</p>
                                    <p class="mt-1 text-xs leading-5 text-green-100">Browse services, doctors, contact details, and appointment options.</p>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            </div>

        </div>
    </div>

    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f0fdf4" fill-opacity="0.5"/>
        </svg>
    </div>
</section>

<!-- SERVICES -->
<section class="bg-gradient-to-b from-green-50/50 to-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-14 text-center reveal reveal-zoom">
            <span class="inline-block rounded-full bg-green-100 px-4 py-1.5 text-sm font-semibold text-green-700">
                What We Offer
            </span>
            <h2 class="mt-4 text-3xl font-bold text-gray-900 sm:text-4xl">Our Main Services</h2>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-slate-600">
                Accessible community-centered healthcare services designed to support the people of Magsaysay.
            </p>
        </div>

        @php
            $homeServices = [
                ['title' => 'General Medical Services', 'text' => 'Check-ups, basic treatment, blood pressure monitoring, first aid, and wound care.', 'initials' => 'GM', 'color' => 'from-green-500 to-green-600 shadow-green-200', 'link' => 'text-green-600 hover:text-green-700'],
                ['title' => 'Vaccination / Immunization', 'text' => 'BCG, Hepatitis B, Pentavalent, Polio, MMR, and available COVID-19 vaccination support.', 'initials' => 'VI', 'color' => 'from-green-500 to-green-600 shadow-green-200', 'link' => 'text-green-600 hover:text-green-700'],
                ['title' => 'Anti-Rabies & Animal Bite Care', 'text' => 'Anti-rabies vaccination, tetanus shots, wound cleaning, and bite treatment guidance.', 'initials' => 'AR', 'color' => 'from-red-500 to-red-600 shadow-red-200', 'link' => 'text-red-600 hover:text-red-700'],
                ['title' => 'Maternal & Child Health', 'text' => 'Prenatal care, postnatal care, newborn screening, baby care, and growth monitoring.', 'initials' => 'MC', 'color' => 'from-pink-500 to-pink-600 shadow-pink-200', 'link' => 'text-pink-600 hover:text-pink-700'],
                ['title' => 'Family Planning & Nutrition', 'text' => 'Family planning counseling, supplies, feeding programs, vitamins, and nutrition advice.', 'initials' => 'FN', 'color' => 'from-lime-500 to-lime-600 shadow-lime-200', 'link' => 'text-lime-700 hover:text-lime-800'],
                ['title' => 'Prevention, Lab, Dental & Special Programs', 'text' => 'TB, dengue, HIV awareness, basic tests, dental care, senior care, and sanitation programs.', 'initials' => 'PH', 'color' => 'from-green-500 to-green-600 shadow-green-200', 'link' => 'text-green-600 hover:text-green-700'],
            ];
        @endphp

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($homeServices as $index => $service)
                <div class="reveal reveal-zoom delay-{{ min($index + 1, 4) }} group relative rounded-2xl border border-gray-100 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-green-100">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br {{ $service['color'] }} text-sm font-bold text-white shadow-lg">
                        {{ $service['initials'] }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $service['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        {{ $service['text'] }}
                    </p>
                    <a href="{{ route('services') }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold transition-colors {{ $service['link'] }}">
                        Learn more
                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- WHY CHOOSE PORTAL + QUICK START -->
<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div class="reveal reveal-left">
                <h2 class="text-3xl font-bold text-green-800 sm:text-4xl">
                    Why use the healthcare portal?
                </h2>

                <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">
                    The Magsaysay Healthcare Portal is designed to make access to healthcare more efficient, more organized, and more convenient for the community.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="reveal reveal-left delay-1 rounded-2xl border border-green-100 bg-green-50 p-4">
                        <h3 class="font-semibold text-green-800">Convenient Appointment Booking</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Request appointments online without needing to visit first.
                        </p>
                    </div>

                    <div class="reveal reveal-left delay-2 rounded-2xl border border-green-100 bg-green-50 p-4">
                        <h3 class="font-semibold text-green-800">Clear Service Information</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Patients can easily explore available healthcare services.
                        </p>
                    </div>

                    <div class="reveal reveal-left delay-3 rounded-2xl border border-green-100 bg-green-50 p-4">
                        <h3 class="font-semibold text-green-800">Portal-Ready Design</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Prepared for future login, records, and account-based features.
                        </p>
                    </div>
                </div>
            </div>

            <div class="reveal reveal-right delay-2 relative overflow-hidden rounded-3xl border border-green-100 bg-gradient-to-br from-green-50 via-white to-green-50 p-8 shadow-lg sm:p-10">
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-green-100/50 blur-2xl"></div>

                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full bg-green-600 px-3 py-1 text-xs font-semibold text-white">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-300 animate-pulse"></span>
                        Quick Actions
                    </span>

                    <h3 class="mt-4 text-2xl font-bold text-gray-900">Get Started Now</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Choose an action below to begin using the portal.
                    </p>

                    <div class="mt-8 space-y-3">
                        <a
                            href="{{ route('appointment') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Request an Appointment</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a
                            href="{{ route('doctors') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Browse Doctors</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        @auth
                        <a
                            href="{{ route('messages.index') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Message Admin</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        @else
                        <a
                            href="{{ route('login') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Message Admin (Login)</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        @endauth

                        <a
                            href="{{ route('services') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a4 4 0 00-5.656 0L12 17.2l-1.772-1.772a4 4 0 10-5.656 5.656l1.772 1.772a4 4 0 005.656 0L12 21.084l1.772 1.772a4 4 0 005.656-5.656l-1.772-1.772z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Explore Services</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a
                            href="{{ route('login') }}"
                            class="group flex items-center justify-between rounded-2xl border border-green-200 bg-white px-6 py-4 transition-all hover:border-green-300 hover:bg-green-50 hover:shadow-md"
                        >
                            <div class="flex items-center gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-gray-900">Login to Portal</span>
                            </div>
                            <svg class="h-5 w-5 text-gray-400 transition-transform group-hover:translate-x-1 group-hover:text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection 

