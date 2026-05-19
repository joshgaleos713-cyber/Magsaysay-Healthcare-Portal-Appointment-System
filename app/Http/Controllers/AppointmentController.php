<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\PortalNotification;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $this->deleteMissedAppointments($request->user()->id);

        $appointments = Appointment::where('user_id', $request->user()->id)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return view('appointment.index', [
            'appointments' => $appointments,
        ]);
    }

    public function create()
    {
        $this->deleteMissedAppointments(auth()->id());

        return view('appointment.index', [
            'bookedDoctorSlots' => $this->bookedDoctorSlots(),
            'bookedTimeSlots' => $this->bookedTimeSlots(),
            'appointmentTimeSlots' => $this->appointmentTimeSlots(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $this->deleteMissedAppointments($user->id);

        $data = $request->validate([
            'doctor' => 'nullable|string|max:255',
            'date' => 'required|date',
            'time' => ['required', 'string', 'max:100', 'in:8:00 AM - 9:00 AM,9:00 AM - 10:00 AM,10:00 AM - 11:00 AM,11:00 AM - 12:00 PM,1:00 PM - 2:00 PM,2:00 PM - 3:00 PM,3:00 PM - 4:00 PM,4:00 PM - 5:00 PM'],
            'location' => 'nullable|string|max:255',
            'clinic_location' => 'nullable|string|max:255',
            'latitude' => 'nullable|string|max:100',
            'longitude' => 'nullable|string|max:100',
            'phone' => ['nullable', 'regex:/^[0-9]+$/', 'max:50'],
            'notes' => 'nullable|string',
        ]);

        if ($this->slotIsFull($data['date'], $data['time'])) {
            return back()
                ->withErrors(['time' => 'This appointment time is already full. Please choose another schedule.'])
                ->withInput();
        }

        if (! empty($data['doctor']) && $this->doctorHasActiveSlot($data['doctor'], $data['date'], $data['time'])) {
            return back()
                ->withErrors(['doctor' => 'This doctor is already booked for the selected date and time. Please choose another doctor or schedule.'])
                ->withInput();
        }

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $data['phone'] ?? null,
            'doctor' => $data['doctor'] ?: 'Any available doctor',
            'date' => $data['date'],
            'time' => $data['time'],
            'location' => $data['location'] ?? null,
            'clinic_location' => $data['clinic_location'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
            'admin_note' => 'Your appointment request is waiting for admin review.',
        ]);

        PortalNotification::create([
            'audience' => 'admin',
            'type' => 'info',
            'title' => 'New appointment request',
            'body' => $user->name.' submitted an appointment request for '.($appointment->date ?? '').' '.($appointment->time ?? '').'.',
            'action_url' => route('admin.appointments.index'),
        ]);

        PortalNotification::create([
            'audience' => 'user',
            'user_id' => $user->id,
            'type' => 'info',
            'title' => 'Appointment request submitted',
            'body' => 'Your appointment request is waiting for admin review.',
            'action_url' => route('appointments.index'),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Appointment submitted successfully.');
    }

    private function doctorHasActiveSlot(string $doctor, string $date, string $time): bool
    {
        return Appointment::query()
            ->where('doctor', $doctor)
            ->whereDate('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
    }

    private function slotIsFull(string $date, string $time): bool
    {
        return Appointment::query()
            ->whereDate('date', $date)
            ->where('time', $time)
            ->whereIn('status', ['pending', 'approved'])
            ->count() >= 2;
    }

    private function bookedDoctorSlots(): array
    {
        return Appointment::query()
            ->whereIn('status', ['pending', 'approved'])
            ->whereNotNull('doctor')
            ->where('doctor', '!=', '')
            ->where('doctor', '!=', 'Any available doctor')
            ->get(['doctor', 'date', 'time'])
            ->groupBy(fn ($appointment) => $appointment->date->toDateString().'|'.$appointment->time)
            ->map(fn ($appointments) => $appointments->pluck('doctor')->values())
            ->toArray();
    }

    private function bookedTimeSlots(): array
    {
        return Appointment::query()
            ->whereIn('status', ['pending', 'approved'])
            ->get(['date', 'time'])
            ->groupBy(fn ($appointment) => $appointment->date->toDateString().'|'.$appointment->time)
            ->map(fn ($appointments) => $appointments->count())
            ->toArray();
    }

    private function appointmentTimeSlots(): array
    {
        return [
            '8:00 AM - 9:00 AM',
            '9:00 AM - 10:00 AM',
            '10:00 AM - 11:00 AM',
            '11:00 AM - 12:00 PM',
            '1:00 PM - 2:00 PM',
            '2:00 PM - 3:00 PM',
            '3:00 PM - 4:00 PM',
            '4:00 PM - 5:00 PM',
        ];
    }

    private function deleteMissedAppointments(?int $userId): void
    {
        if (! $userId) {
            return;
        }

        Appointment::query()
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('date', '<', now()->toDateString())
            ->delete();
    }
}
