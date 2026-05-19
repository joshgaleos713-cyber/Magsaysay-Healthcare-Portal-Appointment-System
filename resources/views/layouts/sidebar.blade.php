<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Care System</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .collapsed {
            width: 4rem;
        }
        .collapsed .sidebar-title {
            display: none;
        }
        .collapsed .sidebar-nav {
            display: none;
        }
        .collapsed .sidebar-auth {
            margin-top: auto;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div class="min-h-screen flex">
        <!-- Left Sidebar (desktop) -->
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:gap-6 lg:overflow-y-auto lg:border-r lg:bg-white lg:px-4 lg:py-6 transition-all duration-300">
            <div class="flex items-center justify-between px-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="h-12 w-12 flex-shrink-0 rounded-full bg-green-50 ring-1 ring-green-200 flex items-center justify-center">
                        <img src="{{ asset('imgs/logo.png') }}" alt="logo" class="h-10 w-10 object-contain">
                    </div>
                    <div class="sidebar-title">
                        <h1 class="text-lg font-bold text-green-800">Magsaysay Healthcare</h1>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-slate-100 transition">
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <nav class="mt-6 flex flex-1 flex-col px-2 sidebar-nav">
                <a href="{{ route('home') }}" class="mb-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Home</a>
                <a href="{{ route('services') }}" class="mb-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('services') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Services</a>
                <a href="{{ route('doctors') }}" class="mb-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('doctors') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Doctors</a>
                <a href="{{ route('appointment') }}" class="mb-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('appointment') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Appointment</a>
                <a href="{{ route('contact') }}" class="mb-1 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('contact') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">Contact</a>

                <div class="mt-4">
                    @guest
                        <a href="{{ route('login') }}" class="block rounded-xl bg-green-700 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-green-800">Login</a>
                    @endguest
                </div>
            </nav>

            <div class="mt-4 px-2 sidebar-auth">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="block rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-800' : 'text-slate-700 hover:bg-green-50 hover:text-green-700' }}">
                        Dashboard
                    </a>

                    <button onclick="openLogoutModal()"
                        class="mt-2 w-full rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                        Logout
                    </button>
                @endauth
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <!-- Top navbar for mobile -->
            <div class="lg:hidden">
                @include('layouts.navbar')
            </div>

            <main class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </div>

    @auth
    <div id="logoutModal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl">
            <h2 class="text-lg font-bold text-slate-800">
                Confirm Logout
            </h2>

            <p class="mt-2 text-sm text-slate-600">
                Are you sure you want to logout from your account?
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <button onclick="closeLogoutModal()"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Cancel
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLogoutModal() {
            document.getElementById('logoutModal').classList.remove('hidden');
            document.getElementById('logoutModal').classList.add('flex');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.add('hidden');
            document.getElementById('logoutModal').classList.remove('flex');
        }

        function toggleSidebar() {
            const aside = document.querySelector('aside');
            aside.classList.toggle('collapsed');
        }
    </script>
    @endauth

</body>
</html>
