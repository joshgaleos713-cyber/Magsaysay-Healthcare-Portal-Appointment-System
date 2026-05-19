<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function userIndex(Request $request)
    {
        $userId = $request->user()->id;

        $baseQuery = PortalNotification::query()
            ->where('audience', 'user')
            ->where('user_id', $userId);

        $unreadCount = (clone $baseQuery)->whereNull('read_at')->count();
        $totalCount = (clone $baseQuery)->count();
        $notifications = $baseQuery->latest()->paginate(12);

        return view('notifications.user', compact('notifications', 'unreadCount', 'totalCount'));
    }

    public function adminIndex(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        // Audience=admin notifications are global (user_id null) OR targeted (user_id=admin id)
        $baseQuery = PortalNotification::query()
            ->where('audience', 'admin')
            ->where(function ($q) use ($admin) {
                $q->whereNull('user_id');
                if ($admin) {
                    $q->orWhere('user_id', $admin->id);
                }
            });

        $unreadCount = (clone $baseQuery)->whereNull('read_at')->count();
        $totalCount = (clone $baseQuery)->count();
        $notifications = $baseQuery->latest()->paginate(12);

        return view('admin.notifications.index', compact('notifications', 'unreadCount', 'totalCount'));
    }

    public function userMarkRead(Request $request, PortalNotification $portalNotification)
    {
        abort_unless($portalNotification->audience === 'user', 404);
        abort_unless((int) $portalNotification->user_id === (int) $request->user()->id, 403);

        $portalNotification->update([
            'read_at' => now(),
        ]);

        return back()->with('status', 'Notification marked as read.');
    }

    public function userMarkAllRead(Request $request)
    {
        PortalNotification::query()
            ->where('audience', 'user')
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'All notifications marked as read.');
    }

    public function userDestroy(Request $request, PortalNotification $portalNotification)
    {
        abort_unless($portalNotification->audience === 'user', 404);
        abort_unless((int) $portalNotification->user_id === (int) $request->user()->id, 403);

        $portalNotification->delete();

        return back()->with('status', 'Notification deleted.');
    }

    public function userDestroySelected(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $deleted = PortalNotification::query()
            ->where('audience', 'user')
            ->where('user_id', $request->user()->id)
            ->whereIn('id', $data['ids'])
            ->delete();

        return back()->with('status', $deleted . ' notification' . ($deleted === 1 ? '' : 's') . ' deleted.');
    }

    public function adminMarkRead(Request $request, PortalNotification $portalNotification)
    {
        abort_unless($portalNotification->audience === 'admin', 404);

        // allow global notifications (user_id null) or ones targeted to this admin
        $admin = Auth::guard('admin')->user();
        $isAllowed = $portalNotification->user_id === null || ((int) $portalNotification->user_id === (int) ($admin?->id ?? 0));
        abort_unless($isAllowed, 403);

        $portalNotification->update([
            'read_at' => now(),
        ]);

        $message = 'Notification marked as read.';
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        return back()->with('status', $message);
    }

    public function adminMarkAllRead(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        PortalNotification::query()
            ->where('audience', 'admin')
            ->where(function ($q) use ($admin) {
                $q->whereNull('user_id');
                if ($admin) {
                    $q->orWhere('user_id', $admin->id);
                }
            })
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'All admin notifications marked as read.');
    }

    public function adminDestroy(Request $request, PortalNotification $portalNotification)
    {
        abort_unless($portalNotification->audience === 'admin', 404);

        $admin = Auth::guard('admin')->user();
        $isAllowed = $portalNotification->user_id === null || ((int) $portalNotification->user_id === (int) ($admin?->id ?? 0));
        abort_unless($isAllowed, 403);

        $portalNotification->delete();

        return back()->with('status', 'Notification deleted.');
    }

    public function adminDestroySelected(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ]);

        $admin = Auth::guard('admin')->user();

        $deleted = PortalNotification::query()
            ->where('audience', 'admin')
            ->where(function ($q) use ($admin) {
                $q->whereNull('user_id');
                if ($admin) {
                    $q->orWhere('user_id', $admin->id);
                }
            })
            ->whereIn('id', $data['ids'])
            ->delete();

        return back()->with('status', $deleted . ' notification' . ($deleted === 1 ? '' : 's') . ' deleted.');
    }
}
