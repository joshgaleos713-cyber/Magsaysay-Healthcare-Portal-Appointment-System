<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Message;
use App\Models\PortalNotification;
use App\Models\Prescription;
use App\Models\Record;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $uid = $user?->id ?? 0;

        Appointment::query()
            ->where('user_id', $uid)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('date', '<', now()->toDateString())
            ->delete();

        $appointments = Appointment::where('user_id', $uid)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $records = Record::where('user_id', $uid)->latest()->get();
        $messages = Message::where('receiver_id', $uid)->latest()->get();
        $prescriptions = Prescription::query()
            ->where('user_id', $uid)
            ->latest()
            ->get();
        $notifications = PortalNotification::where('audience', 'user')
            ->where('user_id', $uid)
            ->latest()
            ->get();

        return view('home.dashboard', [
            'appointments' => $appointments,
            'records' => $records,
            'messages' => $messages,
            'prescriptions' => $prescriptions,
            'notifications' => $notifications,
        ]);
    }
}
