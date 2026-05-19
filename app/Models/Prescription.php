<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'medications',
        'status',
        'refill_status',
        'refill_count',
        'refill_available',
        'instructions',
        'doctor',
        'assigned_staff_id',
        'dosage',
        'frequency',
        'quantity',
        'start_date',
        'end_date',
        'pharmacy_notes',
        'patient_notes',
        'last_taken_at',
        'taken_count',
        'refill_requested_at',
        'last_refilled_at',
    ];

    protected $casts = [
        'refill_count' => 'integer',
        'refill_available' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'last_taken_at' => 'datetime',
        'taken_count' => 'integer',
        'refill_requested_at' => 'datetime',
        'last_refilled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedStaff()
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }
}
