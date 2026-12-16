<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $appointments = Appointment::with(['doctor', 'room', 'payments'])
            ->where('user_ID', $request->user()->user_ID)
            ->latest()
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        return view('appointments.create', [
            'doctors' => Doctor::orderBy('firstName')->get(),
            'rooms' => Room::where('status', 'Available')->orderBy('room_number')->get(),

        ]);
    }

    
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'doctor_ID' => ['required', 'integer', 'exists:doctors,doctor_ID'],
        'room_ID' => ['required', 'integer', 'exists:rooms,room_ID'],
        'appointment_date' => ['required', 'date', 'after_or_equal:today'],
        'appointment_time' => ['required', 'date_format:H:i'],
        'reason' => ['required', 'string', 'max:255'],
    ]);

    try {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'CALL sp_create_appointment(?, ?, ?, ?, ?, ?)',
                [
                    $request->user()->user_ID,
                    $validated['doctor_ID'],
                    $validated['room_ID'],
                    $validated['appointment_date'],
                    $validated['appointment_time'],
                    $validated['reason'],
                ]
            );
        } else {
            $bookingFailure = DB::transaction(function () use ($validated, $request) {
                $room = Room::where('room_ID', $validated['room_ID'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($room->status !== 'Available') {
                    return 'room_unavailable';
                }

                $requestedMinutes = ((int) substr($validated['appointment_time'], 0, 2) * 60)
                    + (int) substr($validated['appointment_time'], 3, 2);
                $hasConflict = Appointment::whereDate('appointment_date', $validated['appointment_date'])
                    ->whereIn('status', ['Pending', 'Approved'])
                    ->where(function ($query) use ($validated) {
                        $query->where('doctor_ID', $validated['doctor_ID'])
                            ->orWhere('room_ID', $validated['room_ID']);
                    })
                    ->get(['appointment_time'])
                    ->contains(function (Appointment $appointment) use ($requestedMinutes) {
                        $existingMinutes = ((int) substr($appointment->appointment_time, 0, 2) * 60)
                            + (int) substr($appointment->appointment_time, 3, 2);

                        return $existingMinutes < $requestedMinutes + 60
                            && $existingMinutes + 60 > $requestedMinutes;
                    });

                if ($hasConflict) {
                    return 'slot_taken';
                }

                Appointment::create([
                    ...$validated,
                    'user_ID' => $request->user()->user_ID,
                    'status' => 'Pending',
                ]);

                return null;
            });

            if ($bookingFailure === 'room_unavailable') {
                return back()->withInput()->withErrors([
                    'room_ID' => 'That room is not currently available.',
                ]);
            }

            if ($bookingFailure === 'slot_taken') {
                return back()->withInput()->withErrors([
                    'appointment_time' => 'The doctor or room is already booked within this one-hour time slot. Please choose another time.',
                ]);
            }
        }

        return redirect()->route('appointments.index')
            ->with('success', 'Your appointment request has been sent.');

    } catch (QueryException $e) {

        if (str_contains(strtolower($e->getMessage()), 'already booked') || str_contains(strtolower($e->getMessage()), 'room')) {
            return back()->withInput()->withErrors([
                'appointment_time' => 'This doctor or room is unavailable during the selected time slot.'
            ]);
        }

        throw $e;
    }
}


    public function cancel(Request $request, int $appointment): RedirectResponse
    {
        $record = Appointment::where('user_ID', $request->user()->user_ID)
            ->findOrFail($appointment);

        if (in_array($record->status, ['Completed', 'Cancelled'], true)) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('CALL sp_update_appointment_status(?, ?)', [
                $record->appointment_ID,
                'Cancelled',
            ]);
        } else {
            $record->update(['status' => 'Cancelled']);
        }

        return back()->with('success', 'Your appointment has been cancelled.');
    }
}
