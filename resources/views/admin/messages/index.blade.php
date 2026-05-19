@extends('layouts.admin.admin')

@section('content')
@php
    $admin = auth('admin')->user();
    $selectedUser = $selectedUserId ? \App\Models\User::find($selectedUserId) : null;
    $totalUnread = collect($conversations)->sum('unread_count');
    $openThreads = collect($conversations)->where('status', 'open')->count();
    $quickReplies = [
        'Thank you for reaching out. We will review your concern and update you shortly.',
        'Your request has been received. Please wait for our healthcare team to verify the details.',
        'Please upload or send the needed document so we can continue processing your request.',
        'Your concern has been resolved. Feel free to message us again if you need more help.',
    ];
@endphp

<div class="space-y-5">
    @if(session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-3xl bg-green-900 p-2 shadow-xl sm:p-4">
        <div class="grid min-h-0 overflow-hidden rounded-2xl bg-white lg:h-[720px] lg:grid-cols-[80px_320px_minmax(0,1fr)] xl:grid-cols-[80px_340px_minmax(0,1fr)]">

            <!-- Left Sidebar -->
            <aside class="hidden bg-green-800 py-6 text-white lg:flex lg:flex-col lg:items-center">
                <div class="mb-10 flex h-12 w-12 items-center justify-center rounded-full bg-white/20 font-bold">
                    {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                </div>

                <nav class="flex flex-col gap-5">
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg p-3 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.messages.index') }}" class="rounded-lg bg-white/20 p-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8M8 16h5M21 12c0 4.418-4.03 8-9 8a10 10 0 01-4.255-.949L3 20l1.395-3.72A7.52 7.52 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg p-3 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </a>

                    <a href="{{ route('admin.records.index') }}" class="rounded-lg p-3 hover:bg-white/10">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 3h8l4 4v14H7V3z"/>
                        </svg>
                    </a>
                </nav>
            </aside>

            <!-- Conversations -->
            <aside class="min-h-0 border-b border-slate-200 bg-white p-3 lg:border-b-0 lg:border-r lg:p-4">
                <div class="mb-3 grid grid-cols-2 gap-2 lg:mb-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-[11px] font-semibold uppercase text-slate-500">Unread</p>
                        <p class="mt-1 text-xl font-bold text-green-800">{{ $totalUnread }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <p class="text-[11px] font-semibold uppercase text-slate-500">Open</p>
                        <p class="mt-1 text-xl font-bold text-slate-800">{{ $openThreads }}</p>
                    </div>
                </div>

                <div class="relative mb-3 lg:mb-4">
                    <input
                        type="text"
                        id="searchConversations"
                        placeholder="Search conversations..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 pl-9 text-sm outline-none focus:border-green-600"
                    >
                    <svg class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <div class="max-h-64 space-y-2 overflow-y-auto lg:max-h-[570px]">
                    @forelse($conversations as $conversation)
                        @if($conversation['user'])
                            <a href="{{ route('admin.messages.index', ['with' => $conversation['user']->id]) }}"
                               class="conversation-item block rounded-xl p-3 transition
                               {{ $selectedUserId == $conversation['user']->id ? 'bg-green-50 border border-green-300' : 'hover:bg-slate-50' }}">

                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-700 text-sm font-bold text-white">
                                        {{ strtoupper(substr($conversation['user']->name, 0, 1)) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="conversation-name truncate text-sm font-semibold text-slate-800">
                                                {{ $conversation['user']->name }}
                                            </p>

                                            @if($conversation['last_message'])
                                                <span class="shrink-0 text-[11px] text-slate-400">
                                                    {{ $conversation['last_message']->created_at?->format('g:i A') }}
                                                </span>
                                            @endif
                                        </div>

                                        <p class="truncate text-xs text-slate-500">
                                            @if($conversation['last_message']?->hasAttachment())
                                                Attachment: {{ Str::limit($conversation['last_message']->attachment_name, 28) }}
                                            @else
                                                {{ $conversation['last_message'] ? Str::limit($conversation['last_message']->body, 35) : 'No messages yet' }}
                                            @endif
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 flex-col items-end gap-1">
                                        @if($conversation['unread_count'] > 0)
                                            <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-green-600 px-1 text-xs text-white">
                                                {{ $conversation['unread_count'] }}
                                            </span>
                                        @endif
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $conversation['status'] === 'resolved' ? 'bg-slate-100 text-slate-500' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ ucfirst($conversation['status']) }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endif
                    @empty
                        <p class="py-10 text-center text-sm text-slate-500">No conversations yet</p>
                    @endforelse
                </div>
            </aside>

            <!-- Chat -->
            <main class="flex h-[min(620px,calc(100vh-11rem))] min-h-[420px] min-w-0 flex-col bg-white lg:h-auto lg:min-h-0">
                @if($selectedUserId && $selectedUser)

                    <!-- Chat Header -->
                    <div class="flex shrink-0 flex-col gap-3 border-b border-slate-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between lg:px-6 lg:py-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-700 font-bold text-white">
                                {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate font-semibold text-slate-800">{{ $selectedUser->name }}</h3>
                                <p class="truncate text-xs text-slate-500">{{ $selectedUser->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $selectedThread?->status === 'resolved' ? 'bg-slate-100 text-slate-600' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ ucfirst($selectedThread?->status ?? 'open') }}
                            </span>
                            <form method="POST" action="{{ route('admin.messages.status', $selectedUser) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $selectedThread?->status === 'resolved' ? 'open' : 'resolved' }}">
                                <button type="submit" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-green-300 hover:bg-green-50">
                                    {{ $selectedThread?->status === 'resolved' ? 'Reopen' : 'Resolve' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div id="messagesContainer" class="min-h-0 flex-1 overflow-y-auto bg-slate-50/70 p-3 sm:p-4 lg:p-5">
                        <div id="messagesList" class="space-y-3">
                            @forelse($messages as $message)
                                <div class="flex {{ $message->sender_id === $admin->id ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[78vw] break-words rounded-2xl px-4 py-2 text-sm shadow-sm sm:max-w-sm
                                        {{ $message->sender_id === $admin->id ? 'bg-green-700 text-white' : 'border border-slate-200 bg-white text-slate-800' }}">
                                        @if($message->body !== '')
                                            <p>{{ $message->body }}</p>
                                        @endif
                                        @if($message->hasAttachment())
                                            @if($message->isImageAttachment())
                                                <button type="button"
                                                        class="message-image mt-2 block overflow-hidden rounded-xl border {{ $message->sender_id === $admin->id ? 'border-white/20' : 'border-slate-200' }}"
                                                        data-src="{{ route('admin.messages.attachment', $message) }}"
                                                        data-name="{{ $message->attachment_name }}">
                                                    <img src="{{ route('admin.messages.attachment', $message) }}"
                                                         alt="{{ $message->attachment_name }}"
                                                         class="max-h-56 w-full max-w-xs object-cover">
                                                </button>
                                            @else
                                                <a href="{{ route('admin.messages.attachment', $message) }}"
                                                   class="mt-2 flex items-center gap-2 rounded-xl {{ $message->sender_id === $admin->id ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-700' }} px-3 py-2 text-xs font-semibold transition hover:opacity-80">
                                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg {{ $message->sender_id === $admin->id ? 'bg-white/20' : 'bg-white' }}">File</span>
                                                    <span class="truncate">{{ $message->attachment_name }}</span>
                                                </a>
                                            @endif
                                        @endif
                                        <div class="mt-1 text-xs {{ $message->sender_id === $admin->id ? 'text-green-100' : 'text-slate-400' }}">
                                            {{ $message->created_at instanceof \Carbon\Carbon ? $message->created_at->format('g:i A') : '' }}
                                            @if($message->sender_id === $admin->id)
                                                · {{ $message->read_at ? 'Read' : 'Sent' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div id="emptyMessages" class="py-12 text-center text-sm text-slate-500">
                                    Start the conversation with {{ $selectedUser->name }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Input -->
                    <div class="shrink-0 border-t border-slate-200 bg-white p-3 sm:p-4">
                        <div class="mb-3 flex gap-2 overflow-x-auto pb-1">
                            @foreach($quickReplies as $reply)
                                <button type="button" class="quick-reply shrink-0 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-green-300 hover:bg-green-50" data-reply="{{ $reply }}">
                                    {{ Str::limit($reply, 38) }}
                                </button>
                            @endforeach
                        </div>

                        <form id="messageForm" class="flex flex-col gap-2 sm:flex-row">
                            <input type="hidden" name="receiver_id" value="{{ $selectedUserId }}">

                            <input
                                type="text"
                                id="messageInput"
                                name="body"
                                placeholder="Type your message to {{ $selectedUser->name }}..."
                                autocomplete="off"
                                class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-green-600 focus:bg-white"
                            >

                            <label class="flex cursor-pointer items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-green-300 hover:bg-green-50">
                                Attach
                                <input type="file" id="attachmentInput" name="attachment" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            </label>

                            <button
                                type="submit"
                                id="sendButton"
                                class="inline-flex items-center justify-center rounded-xl bg-green-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50"
                            >
                                Send
                            </button>
                        </form>
                        <p id="attachmentName" class="mt-2 hidden text-xs font-medium text-slate-500"></p>
                    </div>

                @else
                    <div class="flex h-full items-center justify-center text-center text-slate-500">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-700">No conversation selected</h3>
                            <p class="text-sm">Choose a chat from the list to start messaging</p>
                        </div>
                    </div>
                @endif
            </main>

        </div>
    </div>
</div>

<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4">
    <div class="relative max-h-full w-full max-w-4xl">
        <button type="button" id="closeImagePreview" class="absolute right-0 top-0 z-10 rounded-bl-xl bg-white px-4 py-2 text-sm font-semibold text-slate-800">
            Close
        </button>
        <img id="imagePreview" src="" alt="" class="max-h-[85vh] w-full rounded-2xl bg-white object-contain">
        <p id="imagePreviewName" class="mt-3 text-center text-sm font-semibold text-white"></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('messageForm');
    const input = document.getElementById('messageInput');
    const container = document.getElementById('messagesContainer');
    const messagesList = document.getElementById('messagesList');
    const btn = document.getElementById('sendButton');
    const searchInput = document.getElementById('searchConversations');
    const attachmentInput = document.getElementById('attachmentInput');
    const attachmentName = document.getElementById('attachmentName');
    const imagePreviewModal = document.getElementById('imagePreviewModal');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewName = document.getElementById('imagePreviewName');
    const closeImagePreview = document.getElementById('closeImagePreview');

    if (container) {
        container.scrollTop = container.scrollHeight;
    }

    if (input) {
        input.focus();
    }

    searchInput?.addEventListener('input', function () {
        const value = this.value.toLowerCase();
        document.querySelectorAll('.conversation-item').forEach(item => {
            const name = item.querySelector('.conversation-name')?.textContent.toLowerCase() || '';
            item.style.display = name.includes(value) ? 'block' : 'none';
        });
    });

    document.querySelectorAll('.quick-reply').forEach(button => {
        button.addEventListener('click', function () {
            input.value = this.dataset.reply || '';
            input.focus();
        });
    });

    attachmentInput?.addEventListener('change', function () {
        if (!this.files.length) {
            attachmentName.classList.add('hidden');
            attachmentName.textContent = '';
            return;
        }

        attachmentName.textContent = 'Attached: ' + this.files[0].name;
        attachmentName.classList.remove('hidden');
    });

    document.addEventListener('click', function (event) {
        const imageButton = event.target.closest('.message-image');
        if (!imageButton) return;

        imagePreview.src = imageButton.dataset.src;
        imagePreview.alt = imageButton.dataset.name || 'Message attachment';
        imagePreviewName.textContent = imageButton.dataset.name || '';
        imagePreviewModal.classList.remove('hidden');
        imagePreviewModal.classList.add('flex');
    });

    closeImagePreview?.addEventListener('click', closePreview);
    imagePreviewModal?.addEventListener('click', function (event) {
        if (event.target === imagePreviewModal) closePreview();
    });

    function closePreview() {
        imagePreviewModal.classList.add('hidden');
        imagePreviewModal.classList.remove('flex');
        imagePreview.src = '';
    }

    form?.addEventListener('submit', function (e) {
        e.preventDefault();

        const body = input.value.trim();
        const hasAttachment = attachmentInput?.files?.length > 0;
        if (!body && !hasAttachment) return;

        btn.disabled = true;
        btn.textContent = 'Sending...';

        const formData = new FormData();
        formData.append('body', body);
        formData.append('receiver_id', document.querySelector('[name="receiver_id"]').value);
        if (hasAttachment) {
            formData.append('attachment', attachmentInput.files[0]);
        }

        fetch('{{ route("admin.messages.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                input.value = '';
                if (attachmentInput) attachmentInput.value = '';
                if (attachmentName) {
                    attachmentName.textContent = '';
                    attachmentName.classList.add('hidden');
                }
                appendMessage(data.message);
                input.focus();
            } else {
                alert(data.message || 'Failed to send message.');
            }
        })
        .catch(error => {
            console.error(error);
            alert('Something went wrong.');
        })
        .finally(() => {
            btn.disabled = false;
            btn.textContent = 'Send';
        });
    });

    function appendMessage(message) {
        const empty = document.getElementById('emptyMessages');
        if (empty) empty.remove();

        const isAdmin = message.sender_id == {{ $admin->id }};
        const div = document.createElement('div');

        div.className = 'flex ' + (isAdmin ? 'justify-end' : 'justify-start');

        div.innerHTML = `
            <div class="max-w-[78vw] break-words rounded-2xl px-4 py-2 text-sm shadow-sm sm:max-w-sm ${isAdmin ? 'bg-green-700 text-white' : 'border border-slate-200 bg-white text-slate-800'}">
                ${message.body ? `<p>${escapeHtml(message.body)}</p>` : ''}
                ${attachmentHtml(message, isAdmin)}
                <div class="mt-1 text-xs ${isAdmin ? 'text-green-100' : 'text-slate-400'}">
                    ${new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}${isAdmin ? ' · Sent' : ''}
                </div>
            </div>
        `;

        messagesList.appendChild(div);
        container.scrollTop = container.scrollHeight;
    }

    function attachmentHtml(message, isAdmin) {
        if (!message.attachment_path) return '';

        const url = `/admin/messages/${message.id}/attachment`;
        const name = escapeHtml(message.attachment_name || 'Attachment');

        if ((message.attachment_mime || '').startsWith('image/')) {
            return `
                <button type="button" class="message-image mt-2 block overflow-hidden rounded-xl border ${isAdmin ? 'border-white/20' : 'border-slate-200'}" data-src="${url}" data-name="${name}">
                    <img src="${url}" alt="${name}" class="max-h-56 w-full max-w-xs object-cover">
                </button>
            `;
        }

        return `
            <a href="${url}" class="mt-2 flex items-center gap-2 rounded-xl ${isAdmin ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-700'} px-3 py-2 text-xs font-semibold transition hover:opacity-80">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg ${isAdmin ? 'bg-white/20' : 'bg-white'}">File</span>
                <span class="truncate">${name}</span>
            </a>
        `;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>
@endsection
