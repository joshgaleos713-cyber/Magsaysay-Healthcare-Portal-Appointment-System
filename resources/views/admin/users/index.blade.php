@extends('layouts.admin.admin')

@section('content')
@php
    $staffMembers = $staffMembers ?? collect();
@endphp
<div class="min-h-screen bg-slate-50">
    <div class="space-y-8">

        <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-8 shadow-sm">
            <div class="absolute right-0 top-0 h-full w-2 bg-slate-800"></div>

            <div class="relative flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                        User Management
                    </div>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Manage Users</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                        Search, filter, promote, and control active access for user accounts.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account Directory</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $users->total() }}</p>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Results</p>
                        <h3 class="mt-2 text-3xl font-bold text-slate-900">{{ $users->total() }}</h3>
                        <p class="mt-1 text-xs text-slate-400">Based on current filters</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-3 text-slate-600 group-hover:bg-slate-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="group rounded-3xl border border-emerald-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Admins</p>
                        <h3 class="mt-2 text-3xl font-bold text-emerald-700">
                            {{ $users->getCollection()->where('is_admin', true)->count() }}
                        </h3>
                        <p class="mt-3 text-xs text-slate-400">On this page</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3 text-emerald-600 group-hover:bg-emerald-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-emerald-500" style="width: {{ $users->getCollection()->where('is_admin', true)->count() > 0 ? min(($users->getCollection()->where('is_admin', true)->count() / $users->total()) * 100, 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="group rounded-3xl border border-green-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-green-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Active</p>
                        <h3 class="mt-2 text-3xl font-bold text-green-700">
                            {{ $users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? (bool) $u->is_active : true)->count() }}
                        </h3>
                        <p class="mt-3 text-xs text-slate-400">On this page</p>
                    </div>
                    <div class="rounded-2xl bg-green-50 p-3 text-green-600 group-hover:bg-green-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-green-500" style="width: {{ $users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? (bool) $u->is_active : true)->count() > 0 ? min(($users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? (bool) $u->is_active : true)->count() / $users->total()) * 100, 100) : 0 }}%"></div>
                </div>
            </div>

            <div class="group rounded-3xl border border-amber-100 bg-white p-5 shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-amber-100/50">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Inactive</p>
                        <h3 class="mt-2 text-3xl font-bold text-amber-700">
                            {{ $users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? ! (bool) $u->is_active : false)->count() }}
                        </h3>
                        <p class="mt-3 text-xs text-slate-400">On this page</p>
                    </div>
                    <div class="rounded-2xl bg-amber-50 p-3 text-amber-600 group-hover:bg-amber-100 group-hover:scale-110 transition-all">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 h-1 w-full rounded-full bg-slate-100">
                    <div class="h-1 rounded-full bg-amber-500" style="width: {{ $users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? ! (bool) $u->is_active : false)->count() > 0 ? min(($users->getCollection()->filter(fn ($u) => property_exists($u, 'is_active') ? ! (bool) $u->is_active : false)->count() / $users->total()) * 100, 100) : 0 }}%"></div>
                </div>
            </div>
        </section>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="group mb-5 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Filter Users</h2>
                    <p class="text-sm text-slate-500">Refine accounts by keyword, role, and access status.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="grid gap-4 md:grid-cols-4">
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700">Search User</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Name, email, or username"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-100"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Role</label>
                        <select
                            name="role"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-100"
                        >
                            <option value="">All</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                        <select
                            name="status"
                            class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-100"
                        >
                            <option value="">All</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3">
                    <button type="submit" class="rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800">
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Reset
                    </a>

                    @if(request()->filled('search') || request()->filled('role') || request()->filled('status'))
                        <div class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                            <span class="font-semibold text-slate-700">Active filters:</span>
                            @if(request()->filled('search'))
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Search: “{{ request('search') }}”</span>
                            @endif
                            @if(request()->filled('role'))
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Role: {{ ucfirst(request('role')) }}</span>
                            @endif
                            @if(request()->filled('status'))
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1">Status: {{ ucfirst(request('status')) }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-200 bg-white px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="group flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Users List</h2>
                        <p class="mt-1 text-sm text-slate-500">Manage portal accounts and administrative access.</p>
                    </div>
                </div>

                <div class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-600">
                    {{ $users->count() }} shown
                </div>
            </div>

            @if($users->count())
                <div class="space-y-3 p-4 lg:hidden">
                    @foreach($users as $user)
                        @php
                            $roleClass = $user->is_admin ? 'border-slate-400 bg-slate-100 text-slate-800' : 'border-slate-200 bg-white text-slate-600';
                            $isActive = property_exists($user, 'is_active') ? $user->is_active : true;
                            $statusClass = $isActive ? 'border-slate-400 bg-slate-100 text-slate-800' : 'border-slate-200 bg-white text-slate-500';
                        @endphp

                        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex min-w-0 items-start gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-slate-50 text-sm font-bold text-slate-700">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-slate-900">{{ $user->name }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $roleClass }}">
                                            {{ $user->is_admin ? 'Admin' : 'User' }}
                                        </span>
                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ $isActive ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <dl class="mt-4 grid gap-3 text-sm">
                                <div class="grid grid-cols-[6rem_minmax(0,1fr)] gap-2">
                                    <dt class="font-semibold text-slate-500">Username</dt>
                                    <dd class="min-w-0 truncate text-slate-800">{{ $user->username ?? 'No username' }}</dd>
                                </div>
                                <div class="grid grid-cols-[6rem_minmax(0,1fr)] gap-2">
                                    <dt class="font-semibold text-slate-500">Phone</dt>
                                    <dd class="min-w-0 truncate text-slate-800">{{ $user->phone ?? 'No phone' }}</dd>
                                </div>
                                <div class="grid grid-cols-[6rem_minmax(0,1fr)] gap-2">
                                    <dt class="font-semibold text-slate-500">Created</dt>
                                    <dd class="text-slate-800">{{ $user->created_at && $user->created_at instanceof \Carbon\Carbon ? $user->created_at->format('Y-m-d') : 'No date' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                @if(!$user->is_admin)
                                        <form method="POST" action="{{ route('admin.users.assignment', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="mb-2 block text-xs font-semibold text-slate-500">Assigned staff</label>
                                        <div class="flex items-center gap-2">
                                            <select name="assigned_admin_id" class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                                                <option value="">Unassigned</option>
                                                @foreach($staffMembers as $staff)
                                                    <option value="{{ $staff->id }}" {{ (int) $user->assigned_admin_id === (int) $staff->id ? 'selected' : '' }}>
                                                        {{ $staff->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                             <button type="submit" class="rounded-xl border border-green-700 bg-green-700 px-3 py-2 text-sm font-semibold text-white hover:bg-green-800 whitespace-nowrap">
                                                 Save
                                             </button>
                                        </div>
                                    </form>

                                    <details class="mt-3 rounded-xl border border-slate-200 bg-white px-3 py-2">
                                        <summary class="cursor-pointer text-xs font-semibold text-green-700">Medical profile</summary>
                                        <div class="mt-2 space-y-1 text-xs text-slate-600">
                                            <p><span class="font-semibold">Blood:</span> {{ $user->blood_type ?? 'Not specified' }}</p>
                                            <p><span class="font-semibold">Allergies:</span> {{ Str::limit($user->allergies ?? 'None listed', 80) }}</p>
                                            <p><span class="font-semibold">Emergency:</span> {{ $user->emergency_contact_name ?? 'Not listed' }} {{ $user->emergency_contact_phone ? '('.$user->emergency_contact_phone.')' : '' }}</p>
                                            <p><span class="font-semibold">Conditions:</span> {{ Str::limit($user->chronic_conditions ?? 'None listed', 80) }}</p>
                                        </div>
                                    </details>
                                @else
                                    <span class="text-sm font-medium text-slate-500">Staff account</span>
                                @endif
                            </div>

                            <div class="mt-4 grid gap-2">
                                @if(!$user->is_admin)
                                    <button type="button"
                                            data-action="make-admin"
                                            data-url="{{ route('admin.users.make-admin', $user->id) }}"
                                            data-original-text="Make Admin"
                                            class="user-action-btn rounded-xl border border-green-800 bg-green-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                                        Make Admin
                                    </button>
                                @else
                                    <button type="button"
                                            data-action="remove-admin"
                                            data-url="{{ route('admin.users.remove-admin', $user->id) }}"
                                            data-original-text="Remove Admin"
                                            class="user-action-btn rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                                        Remove Admin
                                    </button>
                                @endif

                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button"
                                            data-action="toggle-active"
                                            data-url="{{ route('admin.users.toggle-active', $user->id) }}"
                                            data-original-text="{{ $isActive ? 'Disable' : 'Activate' }}"
                                            class="user-action-btn rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                                        {{ $isActive ? 'Disable' : 'Activate' }}
                                    </button>

                                    @if(auth('admin')->id() !== $user->id && auth()->id() !== $user->id)
                                        <button type="button"
                                                data-action="delete-user"
                                                data-url="{{ route('admin.users.destroy', $user->id) }}"
                                                data-original-text="Delete"
                                                class="user-action-btn rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 disabled:opacity-50">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">User</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Assignment / Medical</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Role</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Created</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($users as $user)
                                @php
                                    $roleClass = $user->is_admin ? 'border-slate-400 bg-slate-100 text-slate-800' : 'border-slate-200 bg-white text-slate-600';
                                    $isActive = property_exists($user, 'is_active') ? $user->is_active : true;
                                    $statusClass = $isActive ? 'border-slate-400 bg-slate-100 text-slate-800' : 'border-slate-200 bg-white text-slate-500';
                                @endphp

                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-white text-xs font-semibold text-slate-600">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                                <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 align-top text-sm text-slate-700">
                                        {{ $user->username ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 align-top text-sm text-slate-700">
                                        {{ $user->phone ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        @if(!$user->is_admin)
                                            <form method="POST" action="{{ route('admin.users.assignment', $user) }}" class="min-w-52">
                                                @csrf
                                                @method('PATCH')
                                                <label class="mb-1 block text-xs font-semibold text-slate-500">Assigned staff</label>
                                                <div class="flex items-center gap-2">
                                                    <select name="assigned_admin_id" class="flex-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                                                        <option value="">Unassigned</option>
                                                        @foreach($staffMembers as $staff)
                                                            <option value="{{ $staff->id }}" {{ (int) $user->assigned_admin_id === (int) $staff->id ? 'selected' : '' }}>
                                                                {{ $staff->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                     <button type="submit" class="rounded-xl border border-green-700 bg-green-700 px-3 py-2 text-xs font-semibold text-white hover:bg-green-800 whitespace-nowrap">
                                                         Save
                                                     </button>
                                                </div>
                                            </form>
                                            <details class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                                                <summary class="cursor-pointer text-xs font-semibold text-green-700">Medical profile</summary>
                                                <div class="mt-2 space-y-1 text-xs text-slate-600">
                                                    <p><span class="font-semibold">Blood:</span> {{ $user->blood_type ?? 'Not specified' }}</p>
                                                    <p><span class="font-semibold">Allergies:</span> {{ Str::limit($user->allergies ?? 'None listed', 80) }}</p>
                                                    <p><span class="font-semibold">Emergency:</span> {{ $user->emergency_contact_name ?? 'Not listed' }} {{ $user->emergency_contact_phone ? '('.$user->emergency_contact_phone.')' : '' }}</p>
                                                    <p><span class="font-semibold">Conditions:</span> {{ Str::limit($user->chronic_conditions ?? 'None listed', 80) }}</p>
                                                </div>
                                            </details>
                                        @else
                                            <span class="text-sm text-slate-400">Staff account</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $roleClass }}">
                                            {{ $user->is_admin ? 'Admin' : 'User' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 align-top">
                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                            {{ $isActive ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 align-top text-sm text-slate-700">
                                        {{ $user->created_at && $user->created_at instanceof \Carbon\Carbon ? $user->created_at->format('Y-m-d') : '' }}
                                    </td>

                                     <td class="px-6 py-4 align-top">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            @if(!$user->is_admin)
                                                <button type="button"
                                                        data-action="make-admin"
                                                        data-url="{{ route('admin.users.make-admin', $user->id) }}"
                                                        data-original-text="Make Admin"
                                                        class="user-action-btn rounded-xl border border-green-800 bg-green-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                                                    Make Admin
                                                </button>
                                            @else
                                                <button type="button"
                                                        data-action="remove-admin"
                                                        data-url="{{ route('admin.users.remove-admin', $user->id) }}"
                                                        data-original-text="Remove Admin"
                                                        class="user-action-btn rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                                                    Remove Admin
                                                </button>
                                            @endif

                                            <button type="button"
                                                    data-action="toggle-active"
                                                    data-url="{{ route('admin.users.toggle-active', $user->id) }}"
                                                    data-original-text="{{ $isActive ? 'Disable' : 'Activate' }}"
                                                    class="user-action-btn rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                                                {{ $isActive ? 'Disable' : 'Activate' }}
                                            </button>

                                            @if(auth('admin')->id() !== $user->id && auth()->id() !== $user->id)
                                                <button type="button"
                                                        data-action="delete-user"
                                                        data-url="{{ route('admin.users.destroy', $user->id) }}"
                                                        data-original-text="Delete"
                                                        class="user-action-btn rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 disabled:opacity-50">
                                                    Delete
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                    {{ $users->links() }}
                </div>
            @else
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-300 bg-white text-sm font-semibold text-slate-600">
                        0
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">No users found</h3>
                    <p class="mt-2 text-sm text-slate-500">Try changing your search or filter settings.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle user action buttons
    document.querySelectorAll('.user-action-btn').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const url = this.getAttribute('data-url');

            let confirmMessage = '';
            switch(action) {
                case 'make-admin':
                    confirmMessage = 'Promote this user to admin?';
                    break;
                case 'remove-admin':
                    confirmMessage = 'Remove admin access for this user?';
                    break;
                case 'toggle-active':
                    confirmMessage = 'Change this user\'s active status?';
                    break;
                case 'delete-user':
                    confirmMessage = 'Delete this user account permanently? This will remove related patient data that depends on this account.';
                    break;
            }

            if (confirmMessage && !confirm(confirmMessage)) {
                return;
            }

            // Disable all buttons and show loading
            document.querySelectorAll('.user-action-btn').forEach(btn => {
                btn.disabled = true;
                if (btn === this) {
                    btn.innerHTML = '<span class="inline-block animate-spin rounded-full h-3 w-3 border-b-2 border-current mr-1"></span>Processing...';
                }
            });

            // Make AJAX request
            fetch(url, {
                method: action === 'delete-user' ? 'DELETE' : 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('success', data.message);

                    // Reload the page to update the UI
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', error.message || 'An error occurred while processing the request');

                // Re-enable buttons and restore original text
                document.querySelectorAll('.user-action-btn').forEach(btn => {
                    btn.disabled = false;
                    const originalText = btn.getAttribute('data-original-text');
                    btn.innerHTML = originalText;
                });
            });
        });
    });

    function showNotification(type, message) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(notification => notification.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center w-6 h-6">
                        ${type === 'success' ?
                            '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' :
                            '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>'
                        }
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">${message}</p>
                </div>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }
});
</script>
@endsection

