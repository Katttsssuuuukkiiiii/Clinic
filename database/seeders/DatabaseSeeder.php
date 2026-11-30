<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@clinic.com'], [
            'firstName' => 'Clinic',
            'lastName' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'Administrator',
        ]);

        $ephraim = User::updateOrCreate(['email' => 'ephraim@clinic.com'], [
            'firstName' => 'Ephraim',
            'lastName' => 'Bareje',
            'password' => Hash::make('password'),
            'role' => 'User',
        ]);

        $leslie = User::updateOrCreate(['email' => 'leslie@clinic.com'], [
            'firstName' => 'Leslie',
            'lastName' => 'Rubia',
            'password' => Hash::make('password'),
            'role' => 'User',
        ]);

        $dentist = Doctor::updateOrCreate(['firstName' => 'Immanuel', 'lastName' => 'Strange'], [
            'specialization' => 'Dentist',
            'contact_number' => '+63 917 555 0101',
            'consultation_fee' => 850.00,
        ]);

        $dermatologist = Doctor::updateOrCreate(['firstName' => 'BomBom', 'lastName' => 'KwakKwak'], [
            'specialization' => 'Dermatologist',
            'contact_number' => '+63 917 555 0102',
            'consultation_fee' => 1000.00,
        ]);

        $dentalRoom = Room::updateOrCreate(['room_number' => '404'], [
            'room_type' => 'Dental Room',
            'status' => 'Available',
        ]);

        $consultationRoom = Room::updateOrCreate(['room_number' => '405'], [
            'room_type' => 'Consultation Room',
            'status' => 'Available',
        ]);

        $ephraimAppointment = Appointment::updateOrCreate([
            'user_ID' => $ephraim->user_ID,
            'doctor_ID' => $dentist->doctor_ID,
            'room_ID' => $dentalRoom->room_ID,
            'appointment_date' => now()->addDay()->toDateString(),
            'appointment_time' => '09:00',
        ], [
            'reason' => 'Routine dental check-up',
            'status' => 'Approved',
        ]);

        $leslieAppointment = Appointment::updateOrCreate([
            'user_ID' => $leslie->user_ID,
            'doctor_ID' => $dermatologist->doctor_ID,
            'room_ID' => $consultationRoom->room_ID,
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:30',
        ], [
            'reason' => 'Skin consultation',
            'status' => 'Pending',
        ]);

        Payment::updateOrCreate(['appointment_ID' => $ephraimAppointment->appointment_ID], [
            'amount' => $dentist->consultation_fee,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'Cash',
            'payment_status' => 'Paid',
        ]);

        Payment::updateOrCreate(['appointment_ID' => $leslieAppointment->appointment_ID], [
            'amount' => $dermatologist->consultation_fee,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'Cash',
            'payment_status' => 'Unpaid',
        ]);
    }
}
