<nav class="sticky top-0 z-50 border-b border-green-200/70 bg-white/95 shadow-sm backdrop-blur-md">
    @php
        $navbarUnreadNotifications = auth()->check()
            ? \App\Models\PortalNotification::where('audience', 'user')
                ->where('user_id', auth()->id())
                ->whereNull('read_at')
                ->count()
            : 0;
    @endphp
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-18 items-center justify-between py-2">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-green-50 ring-1 ring-green-200">
                    <img src="{{ asset('imgs/logo.png') }}" alt="Magsaysay Logo" class="h-10 w-10 object-contain">
                </div>

                <div class="min-w-0">
                    <h1 class="truncate text-base font-bold leading-tight text-green-800 sm:text-lg lg:text-xl">
                        Magsaysay Healthcare
                    </h1>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Home</a>
                <a href="{{ route('services') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('services') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Services</a>
                <a href="{{ route('doctors') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('doctors') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Doctors</a>
                <a href="{{ route('appointment') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('appointment') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Appointment</a>
                <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('contact') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Contact</a>

                @guest
                    <a href="{{ route('login') }}" class="ml-2 inline-flex items-center rounded-xl bg-green-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800 hover:shadow">
                        Login
                    </a>
                @endguest

                @auth
                    <a
                        href="{{ route('notifications.user') }}"
                        class="relative ml-2 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 ring-1 ring-green-200 transition hover:bg-green-100"
                        title="Notifications"
                        aria-label="Notifications"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                        </svg>
                        @if($navbarUnreadNotifications > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                {{ $navbarUnreadNotifications > 9 ? '9+' : $navbarUnreadNotifications }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('dashboard') }}" class="ml-2 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                        Dashboard
                    </a>
                @endauth
            </div>

            <div class="flex items-center gap-2 lg:hidden">
                @auth
                    <a
                        href="{{ route('notifications.user') }}"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-700 ring-1 ring-green-200 transition hover:bg-green-100"
                        title="Notifications"
                        aria-label="Notifications"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                        </svg>
                        @if($navbarUnreadNotifications > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">
                                {{ $navbarUnreadNotifications > 9 ? '9+' : $navbarUnreadNotifications }}
                            </span>
                        @endif
                    </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button
                    id="mobile-menu-button"
                    type="button"
                    class="inline-flex items-center justify-center rounded-xl p-2 text-green-800 transition hover:bg-green-50"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                >
                    <svg id="menu-open-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                    <svg id="menu-close-icon" xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden border-t border-green-100 pb-4 pt-3 lg:hidden">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                    Home
                </a>

                <a href="{{ route('services') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('services') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                    Services
                </a>

                <a href="{{ route('doctors') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('doctors') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                    Doctors
                </a>

                <a href="{{ route('appointment') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('appointment') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                    Appointment
                </a>

                <a href="{{ route('contact') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('contact') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                    Contact
                </a>

                @guest
                    <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center rounded-xl bg-green-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                        Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('menu-open-icon');
        const closeIcon = document.getElementById('menu-close-icon');

        menuButton.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');

            const expanded = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', !expanded);
        });
    });
</script>
