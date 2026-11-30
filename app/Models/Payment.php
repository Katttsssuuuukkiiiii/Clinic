<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $primaryKey = 'payment_ID';

    protected $fillable = [
        'appointment_ID',
        'amount',
        'payment_date',
        'payment_method',
        'payment_status',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_ID', 'appointment_ID');
    }
}
