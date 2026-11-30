<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $primaryKey = 'room_ID';

    protected $fillable = [
        'room_number',
        'room_type',
        'status',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'room_ID', 'room_ID');
    }
}
