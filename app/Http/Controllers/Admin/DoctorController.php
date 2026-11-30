<?php

namespace App\Http\Controllers\Admin;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;

class DoctorController extends ClinicResourceController
{
    protected function slug(): string
    {
        return 'doctors';
    }

    protected function title(): string
    {
        return 'Doctor';
    }

    protected function modelClass(): string
    {
        return Doctor::class;
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'specialization' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:255'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            ['name' => 'firstName', 'label' => 'First name', 'type' => 'text'],
            ['name' => 'lastName', 'label' => 'Last name', 'type' => 'text'],
            ['name' => 'specialization', 'label' => 'Specialization', 'type' => 'text'],
            ['name' => 'contact_number', 'label' => 'Contact number', 'type' => 'text'],
            ['name' => 'consultation_fee', 'label' => 'Consultation fee (₱)', 'type' => 'number', 'step' => '0.01', 'min' => '0'],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Doctor', 'value' => fn (Doctor $doctor) => 'Dr. '.$doctor->firstName.' '.$doctor->lastName],
            ['label' => 'Specialty', 'value' => fn (Doctor $doctor) => $doctor->specialization],
            ['label' => 'Contact', 'value' => fn (Doctor $doctor) => $doctor->contact_number],
            ['label' => 'Consultation fee', 'value' => fn (Doctor $doctor) => '₱'.number_format((float) $doctor->consultation_fee, 2)],
        ];
    }
}
