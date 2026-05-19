<?php

namespace App\Http\Controllers;

use App\Events\GeneralNotification;
use App\Models\PortalNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'regex:/^[0-9]+$/', 'max:50'],
            'subject' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $subject = Str::headline($data['subject']);
        $phone = filled($data['phone'] ?? null) ? " Phone: {$data['phone']}." : '';

        $notification = PortalNotification::create([
            'audience' => 'admin',
            'type' => 'info',
            'title' => 'New contact message: '.$subject,
            'body' => "{$data['name']} ({$data['email']}) sent a contact message.{$phone} Message: {$data['message']}",
            'action_url' => route('admin.notifications.index'),
        ]);

        try {
            broadcast(new GeneralNotification(
                $notification->title,
                "{$data['name']} sent a new contact message.",
                'info'
            ))->toOthers();
        } catch (\Throwable $e) {
            Log::warning('Contact notification broadcast failed.', [
                'notification_id' => $notification->id,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('status', 'Your message was sent to the admin team. We will get back to you soon.');
    }
}
