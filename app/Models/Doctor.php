<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $primaryKey = 'doctor_ID';

    protected $fillable = [
        'firstName',
        'lastName',
        'specialization',
        'contact_number',
        'consultation_fee',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_ID', 'doctor_ID');
    }
}
