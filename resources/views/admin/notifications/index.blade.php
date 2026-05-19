@extends('layouts.admin.admin')

@section('content')
@php
    $unreadCount = $unreadCount ?? 0;
    $totalCount = $totalCount ?? (method_exists($notifications, 'total') ? $notifications->total() : $notifications->count());
    $readCount = max($totalCount - $unreadCount, 0);

    $typeStyles = [
        'success' => ['label' => 'Success', 'dot' => 'bg-emerald-500', 'icon' => 'bg-emerald-50 text-emerald-700', 'pill' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
        'warning' => ['label' => 'Warning', 'dot' => 'bg-amber-500', 'icon' => 'bg-amber-50 text-amber-700', 'pill' => 'bg-amber-50 text-amber-700 ring-amber-200'],
        'danger' => ['label' => 'Important', 'dot' => 'bg-rose-500', 'icon' => 'bg-rose-50 text-rose-700', 'pill' => 'bg-rose-50 text-rose-700 ring-rose-200'],
        'info' => ['label' => 'Update', 'dot' => 'bg-green-500', 'icon' => 'bg-green-50 text-green-700', 'pill' => 'bg-green-50 text-green-700 ring-green-200'],
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-green-700">Admin Notification Center</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Operational updates</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-500">Track appointment requests, reports, messages, and system alerts without losing context.</p>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center sm:min-w-80">
                <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                    <p class="text-xl font-bold text-slate-900">{{ $totalCount }}</p>
                    <p class="text-xs font-medium text-slate-500">Total</p>
                </div>
                <div class="rounded-xl bg-green-50 px-4 py-3 ring-1 ring-green-200">
                    <p class="text-xl font-bold text-green-800">{{ $unreadCount }}</p>
                    <p class="text-xs font-medium text-green-700">Unread</p>
                </div>
                <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                    <p class="text-xl font-bold text-slate-700">{{ $readCount }}</p>
                    <p class="text-xs font-medium text-slate-500">Read</p>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="space-y-4 border-b border-slate-200 p-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative max-w-xl flex-1">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 110-15 7.5 7.5 0 010 15z" />
                    </svg>
                    <input id="notificationSearch" type="search" class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-green-500 focus:bg-white focus:ring-4 focus:ring-green-100" placeholder="Search admin notifications">
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Refresh
                    </button>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-green-700 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Mark all read
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <form id="bulkDeleteForm" method="POST" action="{{ route('admin.notifications.destroy-selected') }}" class="flex flex-col gap-3 rounded-xl bg-slate-50 p-3 ring-1 ring-slate-200 sm:flex-row sm:items-center sm:justify-between" onsubmit="return confirm('Delete selected notifications?');">
                @csrf
                @method('DELETE')
                <div class="flex flex-wrap items-center gap-3">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <input id="selectAllNotifications" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                        Select visible
                    </label>
                    <button id="selectEveryNotification" type="button" class="text-sm font-semibold text-green-700 transition hover:text-green-900">
                        Select all
                    </button>
                    <button id="clearNotificationSelection" type="button" class="text-sm font-semibold text-slate-500 transition hover:text-slate-700">
                        Clear
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <span id="selectedNotificationCount" class="text-sm font-medium text-slate-500">0 selected</span>
                    <button id="deleteSelectedNotifications" type="submit" disabled class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3m-8 0h10" />
                        </svg>
                        Delete selected
                    </button>
                </div>
            </form>

            <div class="flex gap-2 overflow-x-auto pb-1" id="notificationFilters">
                <button type="button" class="notification-filter rounded-full bg-green-700 px-4 py-2 text-sm font-semibold text-white" data-filter="all">All</button>
                <button type="button" class="notification-filter rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" data-filter="unread">Unread</button>
                <button type="button" class="notification-filter rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" data-filter="success">Success</button>
                <button type="button" class="notification-filter rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" data-filter="warning">Warning</button>
                <button type="button" class="notification-filter rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50" data-filter="danger">Important</button>
            </div>
        </div>

        @if(session('status'))
            <div class="mx-5 mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if($notifications->count())
            <div class="divide-y divide-slate-100" id="notificationList">
                @foreach($notifications as $n)
                    @php
                        $type = strtolower($n->type ?? 'info');
                        $style = $typeStyles[$type] ?? $typeStyles['info'];
                    @endphp
                    <article class="notification-item grid gap-4 px-5 py-4 transition hover:bg-slate-50 {{ $n->read_at ? 'bg-white' : 'bg-green-50/40' }} lg:grid-cols-[minmax(0,1fr)_auto]"
                             data-type="{{ $type }}"
                             data-read="{{ $n->read_at ? 'read' : 'unread' }}"
                             data-search="{{ strtolower(($n->title ?? '') . ' ' . ($n->body ?? '') . ' ' . $type) }}">
                        <div class="flex min-w-0 gap-4">
                            <label class="mt-3 shrink-0" title="Select notification">
                                <span class="sr-only">Select notification</span>
                                <input type="checkbox" name="ids[]" value="{{ $n->id }}" form="bulkDeleteForm" class="notification-select h-4 w-4 rounded border-slate-300 text-green-700 focus:ring-green-600">
                            </label>
                            <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $style['icon'] }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                                </svg>
                                @if(!$n->read_at)
                                    <span class="absolute -right-1 -top-1 h-3 w-3 rounded-full bg-green-500 ring-2 ring-white"></span>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 {{ $style['pill'] }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $style['dot'] }}"></span>
                                        {{ $style['label'] }}
                                    </span>
                                    @if(!$n->read_at)
                                        <span class="rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-200">New</span>
                                    @endif
                                    <span class="text-xs text-slate-400">{{ optional($n->created_at)->diffForHumans() }}</span>
                                </div>

                                <h2 class="mt-2 text-base font-bold text-slate-900">{{ $n->title }}</h2>
                                @if($n->body)
                                    <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-600">{{ $n->body }}</p>
                                @endif
                                <p class="mt-2 text-xs text-slate-400">{{ optional($n->created_at)->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                            @if($n->action_url)
                                <a href="{{ $n->action_url }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-green-50 hover:text-green-700">
                                    View
                                </a>
                            @endif
                            @if(!$n->read_at)
                                <form method="POST" action="{{ route('admin.notifications.read', $n->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-green-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-green-800">Mark read</button>
                                </form>
                            @else
                                <span class="rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-500">Read</span>
                            @endif
                            <form method="POST" action="{{ route('admin.notifications.destroy', $n->id) }}" onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="emptyFilterState" class="hidden px-5 py-14 text-center">
                <h3 class="text-lg font-bold text-slate-800">No matching notifications</h3>
                <p class="mt-2 text-sm text-slate-500">Try a different filter or search term.</p>
            </div>

            @if(method_exists($notifications, 'hasPages') && $notifications->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        @else
            <div class="px-5 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">No notifications yet</h3>
                <p class="mt-2 text-sm text-slate-500">New admin updates will appear here.</p>
            </div>
        @endif
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('.notification-filter');
    const search = document.getElementById('notificationSearch');
    const items = document.querySelectorAll('.notification-item');
    const empty = document.getElementById('emptyFilterState');
    const selectAll = document.getElementById('selectAllNotifications');
    const selectedCount = document.getElementById('selectedNotificationCount');
    const deleteSelected = document.getElementById('deleteSelectedNotifications');
    const selectEvery = document.getElementById('selectEveryNotification');
    const clearSelection = document.getElementById('clearNotificationSelection');
    const checkboxes = document.querySelectorAll('.notification-select');
    let activeFilter = 'all';

    const visibleItems = () => Array.from(items).filter((item) => !item.classList.contains('hidden'));

    const updateSelection = () => {
        const selected = Array.from(checkboxes).filter((box) => box.checked).length;
        selectedCount.textContent = selected + ' selected';
        deleteSelected.disabled = selected === 0;

        const visibleBoxes = visibleItems().map((item) => item.querySelector('.notification-select')).filter(Boolean);
        selectAll.checked = visibleBoxes.length > 0 && visibleBoxes.every((box) => box.checked);
        selectAll.indeterminate = visibleBoxes.some((box) => box.checked) && !selectAll.checked;
    };

    const update = () => {
        const query = (search?.value || '').trim().toLowerCase();
        let visible = 0;

        items.forEach((item) => {
            const matchesFilter = activeFilter === 'all'
                || (activeFilter === 'unread' && item.dataset.read === 'unread')
                || item.dataset.type === activeFilter;
            const matchesSearch = !query || item.dataset.search.includes(query);
            const show = matchesFilter && matchesSearch;

            item.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        empty?.classList.toggle('hidden', visible !== 0);
        updateSelection();
    };

    filters.forEach((button) => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;
            filters.forEach((filter) => {
                filter.classList.toggle('bg-green-700', filter === button);
                filter.classList.toggle('text-white', filter === button);
                filter.classList.toggle('border', filter !== button);
                filter.classList.toggle('border-slate-200', filter !== button);
                filter.classList.toggle('bg-white', filter !== button);
                filter.classList.toggle('text-slate-600', filter !== button);
            });
            update();
        });
    });

    search?.addEventListener('input', update);
    checkboxes.forEach((box) => box.addEventListener('change', updateSelection));
    selectAll?.addEventListener('change', () => {
        visibleItems().forEach((item) => {
            const box = item.querySelector('.notification-select');
            if (box) box.checked = selectAll.checked;
        });
        updateSelection();
    });
    selectEvery?.addEventListener('click', () => {
        checkboxes.forEach((box) => {
            box.checked = true;
        });
        updateSelection();
    });
    clearSelection?.addEventListener('click', () => {
        checkboxes.forEach((box) => {
            box.checked = false;
        });
        updateSelection();
    });
});
</script>
@endsection
