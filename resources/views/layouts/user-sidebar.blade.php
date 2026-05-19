<aside class="portal-sidebar fixed top-0 left-0 z-40 hidden h-screen w-20 flex-col overflow-y-auto border-r border-slate-200 bg-white shadow-sm lg:flex" data-portal-sidebar data-sidebar-storage-key="user-sidebar-expanded">
    @php
        $signedInUser = auth()->user();
        $userUnreadNotifications = auth()->check()
            ? \App\Models\PortalNotification::where('audience', 'user')
                ->where('user_id', auth()->id())
                ->whereNull('read_at')
                ->count()
            : 0;
    @endphp
    <div class="border-b border-slate-200 px-3 py-5">
        <a href="{{ route('dashboard') }}" class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-2xl" title="Magsaysay Healthcare" aria-label="Magsaysay Healthcare">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-50 ring-1 ring-green-200">
                <img src="{{ asset('imgs/logo.png') }}" alt="Magsaysay Logo" class="h-9 w-9 object-contain">
            </div>
            <span class="portal-sidebar-label min-w-0">
                <span class="block truncate text-sm font-bold text-green-800">Magsaysay Healthcare</span>
                <span class="block truncate text-xs font-medium text-slate-500">Patient Portal</span>
            </span>
        </a>

        <button type="button" class="portal-sidebar-link mt-4 flex h-10 w-12 items-center justify-center rounded-xl text-slate-600 transition hover:bg-green-50 hover:text-green-700" data-sidebar-toggle title="Expand sidebar" aria-label="Expand sidebar" aria-expanded="false">
            <svg class="portal-sidebar-toggle-collapsed h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM9 4v16m5-7h4m0 0l-2-2m2 2l-2 2" />
            </svg>
            <svg class="portal-sidebar-toggle-expanded h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM9 4v16m9-7h-4m0 0l2-2m-2 2l2 2" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 px-3 py-4">
        <a href="{{ route('appointments.create') }}"
           class="portal-sidebar-link mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-green-700 text-white shadow-lg shadow-green-700/20 transition hover:-translate-y-0.5 hover:bg-green-800"
           title="Book Appointment"
           aria-label="Book Appointment">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
            </svg>
            <span class="portal-sidebar-label text-sm font-bold">Book Appointment</span>
        </a>

        <div class="space-y-5">
            <div>
                <p class="sr-only">Overview</p>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('dashboard') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Dashboard"
                       aria-label="Dashboard">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10h14V10" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Dashboard</span>
                    </a>

                    <a href="{{ route('notifications.user') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('notifications.user') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Notifications"
                       aria-label="Notifications">
                        <span class="relative flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                            </svg>
                            @if($userUnreadNotifications > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                    {{ $userUnreadNotifications > 9 ? '9+' : $userUnreadNotifications }}
                                </span>
                            @endif
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Notifications</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="sr-only">Care Services</p>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('appointments.index') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('appointments.*') || request()->routeIs('appointment') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Appointments"
                       aria-label="Appointments">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Appointments</span>
                    </a>

                    <a href="{{ route('records.index') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('records.index') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Medical Records"
                       aria-label="Medical Records">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Medical Records</span>
                    </a>

                    <a href="{{ route('prescriptions.index') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('prescriptions.index') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Prescriptions"
                       aria-label="Prescriptions">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.4 15.4a4 4 0 00-5.6 0L12 17.2l-1.8-1.8a4 4 0 10-5.6 5.6l1.8 1.8a4 4 0 005.6 0l.1-.1.1.1a4 4 0 005.6 0l1.8-1.8a4 4 0 000-5.6z" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Prescriptions</span>
                    </a>
                </div>
            </div>

            <div>
                <p class="sr-only">Account</p>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('messages.index') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('messages.index') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Messages"
                       aria-label="Messages">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.4-4 8-9 8a10 10 0 01-4.3-.9L3 20l1.4-3.7A7.6 7.6 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Messages</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="portal-sidebar-link flex h-12 w-12 items-center justify-center rounded-xl transition {{ request()->routeIs('profile.edit') ? 'bg-green-100 text-green-800 ring-1 ring-green-200 shadow-sm' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}"
                       title="Profile"
                       aria-label="Profile">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/70 ring-1 ring-slate-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20a8 8 0 0116 0" />
                            </svg>
                        </span>
                        <span class="portal-sidebar-label text-sm font-semibold">Profile</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="portal-sidebar-account mt-5">
            <div class="relative">
                <button type="button" class="portal-sidebar-account-link flex h-12 w-full items-center gap-3 rounded-2xl bg-slate-50 px-2 text-sm transition hover:bg-green-50" data-account-toggle aria-haspopup="true" aria-expanded="false" title="{{ $signedInUser->name ?? 'Account' }}">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20a8 8 0 0116 0" />
                        </svg>
                    </span>
                    <span class="portal-sidebar-label min-w-0 hidden lg:block">
                        <span class="block truncate text-sm font-bold text-slate-800">{{ $signedInUser->name ?? 'Patient' }}</span>
                        <span class="block truncate text-xs text-slate-500">{{ $signedInUser->email ?? 'Signed in' }}</span>
                    </span>
                    <svg class="ml-auto h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div class="account-dropdown hidden absolute right-0 bottom-full mb-3 w-56 rounded-xl bg-white p-2 shadow-lg ring-1 ring-slate-100 z-50" data-account-menu role="menu" aria-hidden="true">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2 hover:bg-slate-50" role="menuitem">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50 text-green-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20a8 8 0 0116 0" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-slate-900 truncate">{{ $signedInUser->name ?? 'Patient' }}</div>
                            <div class="text-xs text-slate-500 truncate">{{ $signedInUser->email ?? '' }}</div>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to logout?');" data-logout-form class="mt-2" role="none">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-red-700 bg-red-50 hover:bg-red-100" title="Logout" data-logout-button role="menuitem">
                            <svg class="h-4 w-4 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
</aside>
