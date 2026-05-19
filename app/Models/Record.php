<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Record extends Model
{
    protected $fillable = [
        'user_id',
        'record_id',
        'title',
        'type',
        'description',
        'file_path',
        'file_name',
        'status',
        'priority',
        'admin_note',
        'uploaded_by',
        'doctor',
        'facility',
        'assigned_staff_id',
        'date',
        'reviewed_at',
        'reviewed_by',
    ];

    protected $casts = [
        'date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_staff_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
