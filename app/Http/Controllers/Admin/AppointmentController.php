<?php

namespace App\Http\Controllers\Admin;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AppointmentController extends ClinicResourceController
{
    protected function slug(): string
    {
        return 'appointments';
    }

    protected function title(): string
    {
        return 'Appointment';
    }

    protected function modelClass(): string
    {
        return Appointment::class;
    }

    protected function relations(): array
    {
        return ['user', 'doctor', 'room'];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'user_ID' => ['required', 'integer', 'exists:users,user_ID'],
            'doctor_ID' => ['required', 'integer', 'exists:doctors,doctor_ID'],
            'room_ID' => ['required', 'integer', 'exists:rooms,room_ID'],
            'appointment_date' => ['required', 'date'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:Pending,Approved,Completed,Cancelled'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            ['name' => 'user_ID', 'label' => 'Patient', 'type' => 'select', 'options' => User::where('role', 'User')->orderBy('firstName')->get()->map(fn (User $user) => ['value' => $user->user_ID, 'label' => $user->firstName.' '.$user->lastName.' · '.$user->email])->all()],
            ['name' => 'doctor_ID', 'label' => 'Doctor', 'type' => 'select', 'options' => Doctor::orderBy('firstName')->get()->map(fn (Doctor $doctor) => ['value' => $doctor->doctor_ID, 'label' => 'Dr. '.$doctor->firstName.' '.$doctor->lastName.' · '.$doctor->specialization])->all()],
            ['name' => 'room_ID', 'label' => 'Room', 'type' => 'select', 'options' => Room::orderBy('room_number')->get()->map(fn (Room $room) => ['value' => $room->room_ID, 'label' => $room->room_number.' · '.$room->room_type.' ('.$room->status.')'])->all()],
            ['name' => 'appointment_date', 'label' => 'Date', 'type' => 'date'],
            ['name' => 'appointment_time', 'label' => 'Time', 'type' => 'time'],
            ['name' => 'reason', 'label' => 'Reason', 'type' => 'textarea'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['Pending', 'Approved', 'Completed', 'Cancelled']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Patient', 'value' => fn (Appointment $item) => $item->user->firstName.' '.$item->user->lastName],
            ['label' => 'Doctor', 'value' => fn (Appointment $item) => 'Dr. '.$item->doctor->firstName.' '.$item->doctor->lastName],
            ['label' => 'Room', 'value' => fn (Appointment $item) => $item->room->room_number],
            ['label' => 'When', 'value' => fn (Appointment $item) => $item->appointment_date.' · '.substr($item->appointment_time, 0, 5)],
            ['label' => 'Reason', 'value' => fn (Appointment $item) => $item->reason],
            ['label' => 'Status', 'value' => fn (Appointment $item) => $item->status],
        ];
    }
}
