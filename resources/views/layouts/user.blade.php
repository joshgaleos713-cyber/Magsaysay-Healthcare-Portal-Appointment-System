<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="user-id" content="{{ auth()->id() }}">
    <meta name="is-admin" content="false">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Portal</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-100 pb-20 text-slate-800 lg:pb-0">
    @php
        $userUnreadNotifications = auth()->check()
            ? \App\Models\PortalNotification::where('audience', 'user')
                ->where('user_id', auth()->id())
                ->whereNull('read_at')
                ->count()
            : 0;
    @endphp

    <div class="min-h-screen">
        @include('layouts.user-sidebar')

        <div class="portal-main min-w-0">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 px-4 py-3 shadow-sm backdrop-blur-md sm:px-6 sm:py-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                    <div class="min-w-0">
                        <h1 class="flex items-center gap-2 truncate text-lg font-bold text-slate-900 sm:text-xl">
                            <img src="/imgs/logo.png" alt="Magsaysay Healthcare Logo" class="h-6 w-auto">
                            <span>Patient Portal</span>
                        </h1>
                        <p class="text-sm font-medium text-slate-500">Welcome back, {{ auth()->user()->name ?? 'Valued Patient' }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                        <a
                            id="notification-btn"
                            href="{{ route('notifications.user') }}"
                            class="relative rounded-xl bg-slate-100 p-2 text-slate-600 ring-1 ring-slate-200 transition-colors hover:bg-slate-200 hover:text-slate-800"
                            title="Notifications"
                            aria-label="Notifications"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                            </svg>
                            @if($userUnreadNotifications > 0)
                                <span id="notification-badge" class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                    {{ $userUnreadNotifications > 9 ? '9+' : $userUnreadNotifications }}
                                </span>
                            @else
                                <span id="notification-badge" class="hidden absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">0</span>
                            @endif
                        </a>

                        <button
                            type="button"
                            onclick="window.location.reload()"
                            class="rounded-xl bg-slate-700 p-2 text-white shadow-sm transition hover:bg-slate-800"
                            title="Refresh this page"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.005 8.005 0 01-15.356-2m0 0A8.005 8.005 0 0019.418 15H15m-7 7 2-2m2 2 2-2" />
                            </svg>
                        </button>

                        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to logout?');" class="lg:hidden" data-logout-form>
                            @csrf
                            <button
                                type="submit"
                                class="rounded-xl bg-red-600 p-2 text-white shadow-sm transition-colors hover:bg-red-700"
                                title="Logout"
                                data-logout-button
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                @yield('content')
            </main>
        </div>

        <nav class="mobile-bottom-nav fixed inset-x-0 z-50 border-t border-slate-200 bg-white/95 px-2 py-2 shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur lg:hidden" aria-label="Mobile portal navigation">
            <div class="mx-auto grid max-w-md grid-cols-5 gap-1">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[11px] font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10" />
                    </svg>
                    <span>Home</span>
                </a>

                <a href="{{ route('appointments.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[11px] font-semibold transition {{ request()->routeIs('appointments.*') ? 'bg-green-50 text-green-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Visits</span>
                </a>

                <a href="{{ route('appointments.create') }}" class="flex flex-col items-center gap-1 rounded-xl bg-green-700 px-2 py-2 text-[11px] font-semibold text-white shadow-sm transition hover:bg-green-800">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
                    </svg>
                    <span>Book</span>
                </a>

                <a href="{{ route('messages.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[11px] font-semibold transition {{ request()->routeIs('messages.index') ? 'bg-green-50 text-green-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.4-4 8-9 8a10 10 0 01-4.3-.9L3 20l1.4-3.7A7.6 7.6 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z" />
                    </svg>
                    <span>Chat</span>
                </a>

                <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-[11px] font-semibold transition {{ request()->routeIs('profile.edit') ? 'bg-green-50 text-green-700' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20a8 8 0 0116 0" />
                    </svg>
                    <span>Me</span>
                </a>
            </div>
        </nav>
    </div>

    

    <script>
        document.querySelectorAll('[data-logout-form]').forEach(function(form) {
            form.addEventListener('submit', function() {
                const btn = form.querySelector('[data-logout-button]');

                if (!btn) return;

                btn.disabled = true;
                btn.innerHTML = '<svg class="h-5 w-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>';
            });
        });

        // Account dropdown toggle
        (function() {
            const toggles = document.querySelectorAll('[data-account-toggle]');

            toggles.forEach(toggle => {
                const menu = toggle.closest('.relative').querySelector('[data-account-menu]');
                if (!menu) return;

                // Open/close on click
                toggle.addEventListener('click', function(e) {
                    const isOpen = !menu.classList.contains('hidden');
                    if (isOpen) {
                        menu.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                        menu.setAttribute('aria-hidden', 'true');
                    } else {
                        menu.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                        menu.setAttribute('aria-hidden', 'false');
                    }
                });

                // Close when clicking outside
                document.addEventListener('click', function(e) {
                    if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                        if (!menu.classList.contains('hidden')) {
                            menu.classList.add('hidden');
                            toggle.setAttribute('aria-expanded', 'false');
                            menu.setAttribute('aria-hidden', 'true');
                        }
                    }
                });
            });
        })();
    </script>
    </body>
</html>
