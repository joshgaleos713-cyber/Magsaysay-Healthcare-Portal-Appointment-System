<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\PortalNotification;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Get conversations with admins
        $conversations = Message::where(function ($query) use ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)->whereHas('receiver', function ($q) {
                    $q->where('is_admin', true);
                });
            })->orWhere(function ($q) use ($user) {
                $q->where('receiver_id', $user->id)->whereHas('sender', function ($q) {
                    $q->where('is_admin', true);
                });
            });
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                // Group by the admin user
                return $message->sender_id === $user->id ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages, $adminUserId) use ($user) {
                $adminUser = User::find($adminUserId);
                $lastMessage = $messages->first();
                $unreadCount = $messages->where('receiver_id', $user->id)->whereNull('read_at')->count();

                return [
                    'user' => $adminUser,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                    'updated_at' => $lastMessage ? $lastMessage->created_at : now(),
                ];
            })
            ->sortByDesc('updated_at')
            ->values();

        // Always show all available admins so users can initiate conversations
        $existingAdminIds = $conversations->pluck('user.id')->toArray();
        $admins = User::where('is_admin', true)->get();

        foreach ($admins as $admin) {
            if (! in_array($admin->id, $existingAdminIds)) {
                $conversations->push([
                    'user' => $admin,
                    'last_message' => null,
                    'unread_count' => 0,
                    'updated_at' => now(),
                ]);
            }
        }

        // Get selected conversation messages
        $selectedUserId = $request->get('with');
        $messages = collect();

        if ($selectedUserId) {
            $messages = Message::where(function ($query) use ($user, $selectedUserId) {
                $query->where('sender_id', $user->id)->where('receiver_id', $selectedUserId)
                    ->orWhere('sender_id', $selectedUserId)->where('receiver_id', $user->id);
            })
                ->with(['sender', 'receiver'])
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark messages as read
            Message::where('sender_id', $selectedUserId)
                ->where('receiver_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return view('messages.index', [
            'conversations' => $conversations,
            'messages' => $messages,
            'selectedUserId' => $selectedUserId,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'body' => 'nullable|required_without:attachment|string|max:1000',
            'receiver_id' => 'required|exists:users,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // Ensure the receiver is an admin
        $receiver = User::findOrFail($request->receiver_id);
        if (! $receiver->is_admin) {
            return response()->json(['error' => 'You can only message administrators.'], 403);
        }

        $message = Message::create(array_merge([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body ?? '',
        ], $this->storeAttachment($request)));

        // Broadcast the message to the receiver
        broadcast(new MessageSent($message))->toOthers();

        // Create a portal notification for admins
        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'info',
            'title' => 'New message from ' . $request->user()->name,
            'body' => $message->body ? Str::limit($message->body, 140) : 'Sent an attachment',
            'action_url' => route('admin.messages.index'),
        ]);

        return response()->json([
            'success' => true,
            'message' => $message->load(['sender', 'receiver']),
        ]);
    }

    public function getMessages(Request $request)
    {
        $request->validate([
            'with' => 'required|exists:users,id',
        ]);

        // Ensure the requested user is an admin
        $otherUser = User::findOrFail($request->with);
        if (! $otherUser->is_admin) {
            return response()->json(['error' => 'Invalid conversation.'], 403);
        }

        $user = $request->user();
        $messages = Message::where(function ($query) use ($user, $request) {
            $query->where('sender_id', $user->id)->where('receiver_id', $request->with)
                ->orWhere('sender_id', $request->with)->where('receiver_id', $user->id);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('sender_id', $request->with)
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function downloadAttachment(Request $request, Message $message)
    {
        $user = $request->user();

        abort_unless(
            (int) $message->sender_id === (int) $user->id || (int) $message->receiver_id === (int) $user->id,
            403
        );
        abort_unless($message->hasAttachment() && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->download($message->attachment_path, $message->attachment_name);
    }

    private function storeAttachment(Request $request): array
    {
        if (! $request->hasFile('attachment')) {
            return [];
        }

        $file = $request->file('attachment');

        return [
            'attachment_path' => $file->store('message-attachments'),
            'attachment_name' => $file->getClientOriginalName(),
            'attachment_mime' => $file->getClientMimeType(),
            'attachment_size' => $file->getSize(),
        ];
    }
}
