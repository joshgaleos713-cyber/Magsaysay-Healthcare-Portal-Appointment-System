@extends('layouts.admin.admin')

@section('content')
<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex items-center gap-4">
        <div class="h-16 w-16 shrink-0 rounded-xl bg-emerald-50 flex items-center justify-center text-2xl font-bold text-emerald-700">
            {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
        </div>
        <div class="min-w-0">
            <h1 class="text-xl font-bold text-slate-900">{{ $admin->name ?? 'Admin' }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $admin->email ?? '' }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
            <h3 class="font-semibold text-slate-700">Account</h3>
            <p class="mt-2 text-sm text-slate-600">Manage your admin account details and contact information.</p>
        </div>

        <div class="flex items-center gap-2">
            @if(Route::has('admin.users.edit'))
                <a href="{{ route('admin.users.edit', $admin->id) }}" class="rounded-2xl border border-emerald-700 bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Edit Profile</a>
            @endif
            <form method="POST" action="{{ route('admin.logout') }}" onsubmit="return confirm('Logout now?');">
                @csrf
                <button type="submit" class="rounded-2xl border border-red-600 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">Logout</button>
            </form>
        </div>
    </div>
</div>
@endsection
