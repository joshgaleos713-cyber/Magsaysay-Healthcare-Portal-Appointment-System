<?php

namespace App\Http\Controllers\Admin;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\PortalNotification;
use App\Models\MessageThread;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminMessageController extends Controller
{
    public function index(Request $request)
    {
        $admin = auth('admin')->user();

        // For admin, show all non-admin users who have messaged
        $conversations = Message::where(function ($query) use ($admin) {
            $query->where(function ($q) use ($admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', '!=', $admin->id);
            })->orWhere(function ($q) use ($admin) {
                $q->where('receiver_id', $admin->id)->where('sender_id', '!=', $admin->id);
            });
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($admin) {
                // Group by the non-admin user
                return $message->sender_id === $admin->id ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages, $userId) use ($admin) {
                $user = User::find($userId);
                if (!$user || $user->is_admin) {
                    return null; // Skip invalid users
                }
                $lastMessage = $messages->first();
                $unreadCount = $messages->where('receiver_id', $admin->id)->whereNull('read_at')->count();
                $thread = $this->threadFor($admin->id, $user->id);

                return [
                    'user' => $user,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                    'updated_at' => $lastMessage ? $lastMessage->created_at : now(),
                    'status' => $thread->status,
                ];
            })
            ->filter() // Remove null entries
            ->sortByDesc('updated_at')
            ->values();

        // Always show all non-admin users so admins can initiate conversations
        $existingUserIds = $conversations->pluck('user.id')->toArray();
        $users = User::where('is_admin', false)->get();

        foreach ($users as $user) {
            if (! in_array($user->id, $existingUserIds)) {
                $conversations->push([
                    'user' => $user,
                    'last_message' => null,
                    'unread_count' => 0,
                    'updated_at' => now(),
                    'status' => $this->threadFor($admin->id, $user->id)->status,
                ]);
            }
        }

        // Get selected conversation messages
        $selectedUserId = $request->get('with');
        $messages = collect();

        if ($selectedUserId) {
            // Validate that the user exists and is not an admin
            $selectedUser = User::find($selectedUserId);
            if (!$selectedUser || $selectedUser->is_admin) {
                $selectedUserId = null;
            } else {
                $messages = Message::where(function ($query) use ($admin, $selectedUserId) {
                    $query->where('sender_id', $admin->id)->where('receiver_id', $selectedUserId)
                        ->orWhere('sender_id', $selectedUserId)->where('receiver_id', $admin->id);
                })
                    ->with(['sender', 'receiver'])
                    ->orderBy('created_at', 'asc')
                    ->get();

                // Mark messages as read
                Message::where('sender_id', $selectedUserId)
                    ->where('receiver_id', $admin->id)
                    ->whereNull('read_at')
                    ->update(['read_at' => now()]);
            }
        }

        $selectedUser = null;
        if ($selectedUserId) {
            $selectedUser = User::find($selectedUserId);
            if (!$selectedUser || $selectedUser->is_admin) {
                $selectedUserId = null;
                $selectedUser = null;
            }
        }

        $selectedThread = $selectedUser
            ? $this->threadFor($admin->id, $selectedUser->id)
            : null;

        return view('admin.messages.index', [
            'conversations' => $conversations,
            'messages' => $messages,
            'selectedUserId' => $selectedUserId,
            'selectedUser' => $selectedUser,
            'selectedThread' => $selectedThread,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'body' => 'nullable|required_without:attachment|string|max:1000',
            'receiver_id' => 'required|exists:users,id',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // Ensure the receiver is not an admin
        $receiver = User::findOrFail($request->receiver_id);
        if ($receiver->is_admin) {
            return response()->json(['error' => 'You can only message patients.'], 403);
        }

        $admin = auth('admin')->user();
        $attachment = $this->storeAttachment($request);
        $thread = $this->threadFor($admin->id, $receiver->id);
        $thread->update([
            'status' => 'open',
            'resolved_at' => null,
            'resolved_by' => null,
        ]);

        $message = Message::create(array_merge([
            'sender_id' => $admin->id,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body ?? '',
        ], $attachment));

        // Broadcast the message to the receiver
        broadcast(new MessageSent($message))->toOthers();

        // Notify the patient (user) about the new message
        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $request->receiver_id,
            'type' => 'info',
            'title' => 'New message from Admin',
            'body' => $message->body ? Str::limit($message->body, 140) : 'Sent an attachment',
            'action_url' => route('messages.index'),
        ]);

        return response()->json([
            'success' => true,
            'message' => $message->load(['sender', 'receiver']),
        ]);
    }

    public function updateStatus(Request $request, User $user)
    {
        abort_if($user->is_admin, 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['open', 'resolved'])],
        ]);

        $admin = auth('admin')->user();
        $thread = $this->threadFor($admin->id, $user->id);

        $thread->update([
            'status' => $data['status'],
            'resolved_at' => $data['status'] === 'resolved' ? now() : null,
            'resolved_by' => $data['status'] === 'resolved' ? $admin->id : null,
        ]);

        return back()->with('status', $data['status'] === 'resolved'
            ? 'Conversation marked as resolved.'
            : 'Conversation reopened.');
    }

    public function downloadAttachment(Message $message)
    {
        $admin = auth('admin')->user();

        abort_unless(
            (int) $message->sender_id === (int) $admin->id || (int) $message->receiver_id === (int) $admin->id,
            403
        );
        abort_unless($message->hasAttachment() && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->download($message->attachment_path, $message->attachment_name);
    }

    public function getMessages(Request $request)
    {
        $request->validate([
            'with' => 'required|exists:users,id',
        ]);

        // Ensure the requested user is not an admin
        $otherUser = User::findOrFail($request->with);
        if ($otherUser->is_admin) {
            return response()->json(['error' => 'Invalid conversation.'], 403);
        }

        $admin = auth('admin')->user();
        $messages = Message::where(function ($query) use ($admin, $request) {
            $query->where('sender_id', $admin->id)->where('receiver_id', $request->with)
                ->orWhere('sender_id', $request->with)->where('receiver_id', $admin->id);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('sender_id', $request->with)
            ->where('receiver_id', $admin->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    private function threadFor(int $adminId, int $userId): MessageThread
    {
        return MessageThread::firstOrCreate([
            'admin_id' => $adminId,
            'user_id' => $userId,
        ], [
            'status' => 'open',
        ]);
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
