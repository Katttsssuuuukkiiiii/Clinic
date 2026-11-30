<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $primaryKey = 'appointment_ID';

    protected $fillable = [
        'user_ID',
        'doctor_ID',
        'room_ID',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_ID', 'user_ID');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_ID', 'doctor_ID');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_ID', 'room_ID');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'appointment_ID', 'appointment_ID');
    }
}
