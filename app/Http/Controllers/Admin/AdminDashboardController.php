<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Message;
use App\Models\Prescription;
use App\Models\Record;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $recordModel = Record::class;
        $messageModel = Message::class;
        $prescriptionModel = Prescription::class;

        $stats = [
            'users' => User::count(),
            'admins' => User::where('is_admin', true)->count(),
            'appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'approved_appointments' => Appointment::where('status', 'approved')->count(),
            'completed_appointments' => Appointment::where('status', 'completed')->count(),
            'records' => class_exists($recordModel) ? $recordModel::count() : 0,
            'reports' => Appointment::count(),
            'messages' => class_exists($messageModel) ? $messageModel::count() : 0,
            'prescriptions' => class_exists($prescriptionModel) ? $prescriptionModel::count() : 0,
        ];

        $recentAppointments = Appointment::latest()->take(6)->get();
        $recentUsers = User::latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments', 'recentUsers'));
    }
}
