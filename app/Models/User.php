<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'name',
        'email',
        'username',
        'phone',
        'password',
        'is_admin',
        'is_active',
        'assigned_admin_id',
        'blood_type',
        'allergies',
        'emergency_contact_name',
        'emergency_contact_phone',
        'current_medications',
        'medical_history',
        'chronic_conditions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    public function assignedUsers()
    {
        return $this->hasMany(User::class, 'assigned_admin_id');
    }

    public function assignedAppointments()
    {
        return $this->hasMany(Appointment::class, 'assigned_staff_id');
    }

    public function assignedRecords()
    {
        return $this->hasMany(Record::class, 'assigned_staff_id');
    }

    public function assignedPrescriptions()
    {
        return $this->hasMany(Prescription::class, 'assigned_staff_id');
    }
}
