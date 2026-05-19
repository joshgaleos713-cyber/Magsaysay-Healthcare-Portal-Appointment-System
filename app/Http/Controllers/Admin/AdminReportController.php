<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Record;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = in_array($request->query('period'), ['weekly', 'monthly', 'yearly'], true)
            ? $request->query('period')
            : 'monthly';

        [$start, $end, $label] = $this->dateRange($period);

        $appointmentBase = Appointment::query()->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        $stats = [
            'appointments' => (clone $appointmentBase)->count(),
            'pending' => (clone $appointmentBase)->where('status', 'pending')->count(),
            'approved' => (clone $appointmentBase)->where('status', 'approved')->count(),
            'completed' => (clone $appointmentBase)->where('status', 'completed')->count(),
            'declined' => (clone $appointmentBase)->where('status', 'declined')->count(),
            'records' => Record::whereBetween('created_at', [$start, $end])->count(),
            'prescriptions' => Prescription::whereBetween('created_at', [$start, $end])->count(),
            'new_users' => User::whereBetween('created_at', [$start, $end])->count(),
        ];

        $doctorLoads = (clone $appointmentBase)
            ->selectRaw('doctor, count(*) as total')
            ->groupBy('doctor')
            ->orderByDesc('total')
            ->get();

        $recentAppointments = (clone $appointmentBase)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'period',
            'label',
            'start',
            'end',
            'stats',
            'doctorLoads',
            'recentAppointments'
        ));
    }

    private function dateRange(string $period): array
    {
        return match ($period) {
            'weekly' => [now()->startOfWeek(), now()->endOfWeek(), 'This Week'],
            'yearly' => [now()->startOfYear(), now()->endOfYear(), 'This Year'],
            default => [now()->startOfMonth(), now()->endOfMonth(), 'This Month'],
        };
    }
}
