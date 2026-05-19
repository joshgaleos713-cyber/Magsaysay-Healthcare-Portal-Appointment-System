@extends('layouts.user')

@section('content')
@php
    $messages = $messages ?? [];
    $totalMessages = count($messages);
@endphp

<div class="space-y-6 sm:space-y-8">
    <!-- Header -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-700 via-green-700 to-emerald-600 px-4 py-8 text-white shadow-xl sm:px-6 sm:py-10 lg:px-10">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-10 left-0 h-32 w-32 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.25em] text-emerald-100">Patient Portal</p>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl md:text-4xl">Messages</h1>
                <p class="mt-3 max-w-2xl text-sm text-emerald-50 md:text-base">
                    Stay connected with your healthcare team, send inquiries, and review previous conversations.
                </p>
            </div>

            <div class="grid w-full grid-cols-2 gap-3 sm:grid-cols-4 lg:w-auto">
                <a href="{{ route('dashboard') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">
                    Dashboard
                </a>
                <a href="{{ route('appointments.index') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">
                    Appointments
                </a>
                <a href="{{ route('records.index') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">
                    Records
                </a>
                <a href="{{ route('profile.edit') }}" class="rounded-2xl bg-white/15 px-4 py-3 text-center text-sm font-semibold text-white backdrop-blur transition hover:bg-white/25">
                    Profile
                </a>
            </div>
        </div>
    </section>

    @if(session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-3xl bg-green-900 p-2 shadow-xl sm:p-4">
        <div class="grid min-h-0 overflow-hidden rounded-2xl bg-white lg:grid-cols-[320px_minmax(0,1fr)_280px] xl:grid-cols-[340px_minmax(0,1fr)_300px]">
        <!-- Conversations Sidebar -->
        <div class="min-h-0 border-b border-slate-200 bg-white p-3 lg:border-b-0 lg:border-r lg:p-4">
            <div>
                <h3 class="mb-3 text-base font-bold text-slate-800 sm:mb-4 sm:text-lg">Conversations</h3>

                <div class="max-h-64 space-y-2 overflow-y-auto lg:max-h-[570px]" id="conversationsList">
                    @forelse($conversations as $conversation)
                        <a href="{{ route('messages.index', ['with' => $conversation['user']->id]) }}"
                           class="block rounded-2xl p-3 transition hover:bg-slate-50 {{ $selectedUserId == $conversation['user']->id ? 'bg-emerald-50 border border-emerald-200' : 'border border-transparent' }}">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-sm font-bold text-white">
                                    {{ strtoupper(substr($conversation['user']->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $conversation['user']->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">
                                        @if($conversation['last_message']?->hasAttachment())
                                            Attachment: {{ Str::limit($conversation['last_message']->attachment_name, 24) }}
                                        @else
                                            {{ $conversation['last_message'] ? Str::limit($conversation['last_message']->body, 30) : 'Start a conversation' }}
                                        @endif
                                    </p>
                                </div>
                                @if($conversation['unread_count'] > 0)
                                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-xs font-bold text-white">
                                        {{ $conversation['unread_count'] }}
                                    </span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-sm text-slate-500">No conversations yet</p>
                            <p class="text-xs text-slate-400 mt-1">Start messaging your healthcare provider</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="min-w-0">
            @if($selectedUserId)
                @php
                    $selectedUser = \App\Models\User::find($selectedUserId);
                @endphp
                <div class="flex h-[min(620px,calc(100vh-11rem))] min-h-[420px] flex-col bg-white lg:h-[720px] lg:min-h-0">
                    <!-- Chat Header -->
                    <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 text-sm font-bold text-white">
                                {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="truncate font-semibold text-slate-800">{{ $selectedUser->name }}</h3>
                                <p class="text-sm text-slate-500">Healthcare Provider</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span id="typingIndicator" class="hidden text-sm text-slate-500">
                                <span class="animate-pulse">typing...</span>
                            </span>
                            <span class="text-xs text-slate-400">Online</span>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div class="flex-1 space-y-3 overflow-y-auto bg-slate-50/70 p-3 sm:space-y-4 sm:p-4" id="messagesContainer">
                        @forelse($messages as $message)
                            <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[78vw] break-words rounded-2xl px-4 py-2 shadow-sm sm:max-w-xs lg:max-w-md {{ $message->sender_id === auth()->id() ? 'bg-emerald-600 text-white' : 'border border-slate-200 bg-white text-slate-800' }}">
                                    @if($message->body !== '')
                                        <p class="text-sm">{{ $message->body }}</p>
                                    @endif
                                    @if($message->hasAttachment())
                                        @if($message->isImageAttachment())
                                            <button type="button"
                                                    class="message-image mt-2 block overflow-hidden rounded-xl border {{ $message->sender_id === auth()->id() ? 'border-white/20' : 'border-slate-200' }}"
                                                    data-src="{{ route('messages.attachment', $message) }}"
                                                    data-name="{{ $message->attachment_name }}">
                                                <img src="{{ route('messages.attachment', $message) }}"
                                                     alt="{{ $message->attachment_name }}"
                                                     class="max-h-56 w-full max-w-xs object-cover">
                                            </button>
                                        @else
                                            <a href="{{ route('messages.attachment', $message) }}"
                                               class="mt-2 flex items-center gap-2 rounded-xl {{ $message->sender_id === auth()->id() ? 'bg-white/15 text-white' : 'bg-white text-slate-700' }} px-3 py-2 text-xs font-semibold transition hover:opacity-80">
                                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg {{ $message->sender_id === auth()->id() ? 'bg-white/20' : 'bg-slate-100' }}">File</span>
                                                <span class="truncate">{{ $message->attachment_name }}</span>
                                            </a>
                                        @endif
                                    @endif
                                    <p class="text-xs mt-1 opacity-70">{{ $message->created_at && $message->created_at instanceof \Carbon\Carbon ? $message->created_at->format('g:i A') : '' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <p class="text-sm text-slate-500">Start a conversation with your healthcare provider</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Message Input -->
                    <div class="border-t border-slate-200 bg-white p-3 sm:p-4">
                        <form id="messageForm" class="flex flex-col gap-3 sm:flex-row">
                            <input type="hidden" name="receiver_id" value="{{ $selectedUserId }}">
                            <input
                                type="text"
                                name="body"
                                id="messageInput"
                                placeholder="Type your message..."
                                class="min-w-0 flex-1 rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-100"
                                maxlength="1000"
                            >
                            <label class="flex cursor-pointer items-center justify-center rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50">
                                Attach
                                <input type="file" name="attachment" id="attachmentInput" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            </label>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-6 py-3 text-white transition-colors hover:bg-emerald-700 disabled:opacity-50"
                                id="sendButton"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                            </button>
                        </form>
                        <p id="attachmentName" class="mt-2 hidden text-xs font-medium text-slate-500"></p>
                    </div>
                </div>
            @else
                <div class="flex h-[min(620px,calc(100vh-11rem))] min-h-[360px] items-center justify-center bg-white p-6 text-center sm:min-h-[520px] sm:p-12 lg:h-[720px]">
                    <div>
                        <div class="mx-auto h-16 w-16 text-slate-300 mb-4">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-700 mb-2">Select a conversation</h3>
                        <p class="text-sm text-slate-500">Choose a healthcare provider from the sidebar to start messaging</p>
                    </div>
                </div>
            @endif
        </div>
        <!-- Side Panel -->
        <div class="hidden space-y-4 border-l border-slate-200 bg-white p-4 lg:block">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Messaging Guidelines</h3>
                <div class="mt-4 space-y-3">
                    <div class="rounded-2xl bg-emerald-50 p-4">
                        <p class="text-sm font-semibold text-emerald-800">For follow-ups</p>
                        <p class="mt-1 text-sm text-slate-600">Use messages for appointment follow-ups, clarification, or non-urgent concerns.</p>
                    </div>

                    <div class="rounded-2xl bg-green-50 p-4">
                        <p class="text-sm font-semibold text-green-800">Response times</p>
                        <p class="mt-1 text-sm text-slate-600">Healthcare staff may respond during clinic working hours.</p>
                    </div>

                    <div class="rounded-2xl bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-800">Emergency cases</p>
                        <p class="mt-1 text-sm text-slate-600">For emergencies, please contact the clinic directly or seek immediate medical help.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800">Quick Actions</h3>
                <div class="mt-4 grid gap-3">
                    <a href="{{ route('appointments.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                        View Appointments
                    </a>
                    <a href="{{ route('records.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                        Open Records
                    </a>
                    <a href="{{ route('prescriptions.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                        View Prescriptions
                    </a>
                </div>
            </div>
        </div>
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
document.addEventListener('DOMContentLoaded', function() {
    const messageForm = document.getElementById('messageForm');
    const messageInput = document.getElementById('messageInput');
    const messagesContainer = document.getElementById('messagesContainer');
    const sendButton = document.getElementById('sendButton');
    const typingIndicator = document.getElementById('typingIndicator');
    const attachmentInput = document.getElementById('attachmentInput');
    const attachmentName = document.getElementById('attachmentName');
    const imagePreviewModal = document.getElementById('imagePreviewModal');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewName = document.getElementById('imagePreviewName');
    const closeImagePreview = document.getElementById('closeImagePreview');

    let isTyping = false;
    let pollInterval;

    // Send message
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

    messageForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        const body = messageInput.value.trim();
        const hasAttachment = attachmentInput?.files?.length > 0;
        if (!body && !hasAttachment) return;

        sendButton.disabled = true;
        messageInput.disabled = true;

        const formData = new FormData();
        formData.append('body', body);
        formData.append('receiver_id', document.querySelector('input[name="receiver_id"]').value);
        if (hasAttachment) {
            formData.append('attachment', attachmentInput.files[0]);
        }

        fetch('/messages', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => {
            return response.text().then(text => {
                let data = null;
                try { data = text ? JSON.parse(text) : {}; } catch (e) { data = { error: text || 'Server error' }; }
                return { ok: response.ok, status: response.status, data };
            });
        })
        .then(({ ok, data }) => {
            if (!ok) {
                const raw = (data && (data.error || data.message)) || '';
                // If server returned an HTML login page (session expired / redirect), redirect user to login
                const bodyText = typeof raw === 'string' ? raw.trim() : '';
                if (bodyText.startsWith('<!DOCTYPE') || bodyText.startsWith('<html')) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const msg = (data && (data.error || data.message)) || 'Failed to send message. Please try again.';
                alert(msg);
                return;
            }
            if (data.success) {
                messageInput.value = '';
                if (attachmentInput) attachmentInput.value = '';
                if (attachmentName) {
                    attachmentName.textContent = '';
                    attachmentName.classList.add('hidden');
                }
                appendMessage(data.message);
                scrollToBottom();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send message. Please try again.');
        })
        .finally(() => {
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        });
    });

    // Typing indicator
    messageInput?.addEventListener('input', function() {
        const body = this.value.trim();
        if (body && !isTyping) {
            isTyping = true;
            // Could send typing indicator to server here
        } else if (!body && isTyping) {
            isTyping = false;
            // Could stop typing indicator here
        }
    });

    function updateMessages(messages) {
        // Handle real-time message updates
        messages.forEach(message => {
            const existingMessage = document.querySelector(`[data-message-id="${message.id}"]`);
            if (!existingMessage) {
                appendMessage(message);
                scrollToBottom();
            }
        });
    }

    function appendMessage(message) {
        const messageDiv = document.createElement('div');
        const isFromUser = message.sender_id == {{ auth()->id() }};
        messageDiv.className = `flex ${isFromUser ? 'justify-end' : 'justify-start'}`;
        messageDiv.setAttribute('data-message-id', message.id);

        messageDiv.innerHTML = `
            <div class="max-w-[78vw] break-words rounded-2xl px-4 py-2 shadow-sm sm:max-w-xs lg:max-w-md ${isFromUser ? 'bg-emerald-600 text-white' : 'border border-slate-200 bg-white text-slate-800'}">
                ${message.body ? `<p class="text-sm">${escapeHtml(message.body)}</p>` : ''}
                ${attachmentHtml(message, isFromUser)}
                <p class="text-xs mt-1 opacity-70">${new Date(message.created_at).toLocaleTimeString('en-PH', {hour: '2-digit', minute:'2-digit', timeZone: 'Asia/Manila'})}</p>
            </div>
        `;

        messagesContainer.appendChild(messageDiv);
    }

    function attachmentHtml(message, isFromUser) {
        if (!message.attachment_path) return '';

        const url = `/messages/${message.id}/attachment`;
        const name = escapeHtml(message.attachment_name || 'Attachment');

        if ((message.attachment_mime || '').startsWith('image/')) {
            return `
                <button type="button" class="message-image mt-2 block overflow-hidden rounded-xl border ${isFromUser ? 'border-white/20' : 'border-slate-200'}" data-src="${url}" data-name="${name}">
                    <img src="${url}" alt="${name}" class="max-h-56 w-full max-w-xs object-cover">
                </button>
            `;
        }

        return `
            <a href="${url}" class="mt-2 flex items-center gap-2 rounded-xl ${isFromUser ? 'bg-white/15 text-white' : 'bg-white text-slate-700'} px-3 py-2 text-xs font-semibold transition hover:opacity-80">
                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg ${isFromUser ? 'bg-white/20' : 'bg-slate-100'}">File</span>
                <span class="truncate">${name}</span>
            </a>
        `;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Scroll to bottom if messages exist
    if ({{ $messages->count() > 0 ? 'true' : 'false' }}) {
        scrollToBottom();
    }
});
</script>
@endsection

