<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            ['label' => 'Patients', 'value' => User::where('role', 'User')->count(), 'icon' => '♡', 'tone' => 'blue'],
            ['label' => 'Doctors', 'value' => Doctor::count(), 'icon' => '✚', 'tone' => 'violet'],
            ['label' => 'Available rooms', 'value' => Room::where('status', 'Available')->count(), 'icon' => '⌂', 'tone' => 'emerald'],
            ['label' => 'Pending requests', 'value' => Appointment::where('status', 'Pending')->count(), 'icon' => '◷', 'tone' => 'amber'],
        ];

        $appointments = Appointment::with(['user', 'doctor', 'room', 'payments'])
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('stats', 'appointments'));
    }
}
