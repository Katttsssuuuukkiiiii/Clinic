<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClinicManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_regular_user_and_never_accepts_a_role(): void
    {
        $response = $this->post(route('register'), [
            'firstName' => 'Jamie',
            'lastName' => 'Patient',
            'email' => 'jamie@example.com',
            'password' => 'long-enough-password',
            'password_confirmation' => 'long-enough-password',
            'role' => 'Administrator',
        ]);

        $user = User::where('email', 'jamie@example.com')->firstOrFail();

        $response->assertRedirect(route('appointments.index'));
        $this->assertSame('User', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_regular_users_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'User']))
            ->get(route('admin.doctors.index'))
            ->assertForbidden();
    }

    public function test_patient_booking_is_pending_and_conflicting_slots_are_rejected(): void
    {
        $patient = User::factory()->create(['role' => 'User']);
        $doctor = $this->createDoctor();
        $room = $this->createRoom();
        $booking = [
            'doctor_ID' => $doctor->doctor_ID,
            'room_ID' => $room->room_ID,
            'appointment_date' => now()->addDays(3)->toDateString(),
            'appointment_time' => '10:30',
            'reason' => 'A routine check-up',
        ];

        $this->actingAs($patient)->post(route('appointments.store'), $booking)
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'user_ID' => $patient->user_ID,
            'doctor_ID' => $doctor->doctor_ID,
            'status' => 'Pending',
        ]);

        $this->get(route('appointments.index'))
            ->assertOk()
            ->assertSee('Dr. Alex Doctor')
            ->assertSee('Pending');
        $this->get(route('appointments.create'))
            ->assertOk()
            ->assertSee('Select a specialist');

        $this->post(route('appointments.store'), $booking)
            ->assertSessionHasErrors('appointment_time');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_patient_cannot_cancel_another_patients_appointment(): void
    {
        $owner = User::factory()->create(['role' => 'User']);
        $otherPatient = User::factory()->create(['role' => 'User']);
        $appointment = $this->createAppointment($owner);

        $this->actingAs($otherPatient)
            ->patch(route('appointments.cancel', $appointment->appointment_ID))
            ->assertNotFound();

        $this->assertDatabaseHas('appointments', [
            'appointment_ID' => $appointment->appointment_ID,
            'status' => 'Pending',
        ]);
    }

    public function test_admin_can_update_appointments_and_create_payments(): void
    {
        $admin = User::factory()->create(['role' => 'Administrator']);
        $patient = User::factory()->create(['role' => 'User']);
        $doctor = $this->createDoctor();
        $room = $this->createRoom();
        $appointment = $this->createAppointment($patient, $doctor, $room);

        $this->actingAs($admin)
            ->put(route('admin.appointments.update', $appointment->appointment_ID), [
                'user_ID' => $patient->user_ID,
                'doctor_ID' => $doctor->doctor_ID,
                'room_ID' => $room->room_ID,
                'appointment_date' => now()->addDays(3)->toDateString(),
                'appointment_time' => '11:00',
                'reason' => 'Follow-up',
                'status' => 'Approved',
            ])
            ->assertRedirect(route('admin.appointments.index'));

        $this->post(route('admin.payments.store'), [
            'appointment_ID' => $appointment->appointment_ID,
            'amount' => '850.00',
            'payment_date' => now()->toDateString(),
            'payment_method' => 'Cash',
            'payment_status' => 'Partial',
        ])->assertRedirect(route('admin.payments.index'));

        $this->assertDatabaseHas('appointments', [
            'appointment_ID' => $appointment->appointment_ID,
            'status' => 'Approved',
        ]);
        $this->assertDatabaseHas('payments', [
            'appointment_ID' => $appointment->appointment_ID,
            'payment_status' => 'Partial',
        ]);
    }

    public function test_admin_can_create_update_and_delete_all_managed_record_types(): void
    {
        $admin = User::factory()->create(['role' => 'Administrator']);
        $patient = User::factory()->create(['role' => 'User']);

        $this->actingAs($admin)->post(route('admin.doctors.store'), [
            'firstName' => 'Taylor',
            'lastName' => 'Reed',
            'specialization' => 'Pediatrics',
            'contact_number' => '555-0199',
            'consultation_fee' => 650,
        ])->assertRedirect(route('admin.doctors.index'));
        $doctor = Doctor::where('firstName', 'Taylor')->firstOrFail();
        $this->get(route('admin.doctors.show', $doctor->doctor_ID))
            ->assertOk()
            ->assertSee('Pediatrics');

        $this->put(route('admin.doctors.update', $doctor->doctor_ID), [
            'firstName' => 'Taylor',
            'lastName' => 'Reed',
            'specialization' => 'Family Medicine',
            'contact_number' => '555-0199',
            'consultation_fee' => 700,
        ])->assertRedirect(route('admin.doctors.index'));

        $this->post(route('admin.rooms.store'), [
            'room_number' => '202',
            'room_type' => 'Consultation Room',
            'status' => 'Available',
        ])->assertRedirect(route('admin.rooms.index'));
        $room = Room::where('room_number', '202')->firstOrFail();
        $this->get(route('admin.rooms.show', $room->room_ID))
            ->assertOk()
            ->assertSee('Consultation Room');

        $this->put(route('admin.rooms.update', $room->room_ID), [
            'room_number' => '202',
            'room_type' => 'Follow-up Room',
            'status' => 'Unavailable',
        ])->assertRedirect(route('admin.rooms.index'));

        $appointmentData = [
            'user_ID' => $patient->user_ID,
            'doctor_ID' => $doctor->doctor_ID,
            'room_ID' => $room->room_ID,
            'appointment_date' => now()->addDays(4)->toDateString(),
            'appointment_time' => '14:00',
            'reason' => 'Follow-up visit',
            'status' => 'Pending',
        ];
        $this->post(route('admin.appointments.store'), $appointmentData)
            ->assertRedirect(route('admin.appointments.index'));
        $appointment = Appointment::where('user_ID', $patient->user_ID)->firstOrFail();
        $this->get(route('admin.appointments.show', $appointment->appointment_ID))
            ->assertOk()
            ->assertSee('Follow-up visit');

        $paymentData = [
            'appointment_ID' => $appointment->appointment_ID,
            'amount' => 700,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'Card',
            'payment_status' => 'Unpaid',
        ];
        $this->post(route('admin.payments.store'), $paymentData)
            ->assertRedirect(route('admin.payments.index'));
        $payment = Payment::where('appointment_ID', $appointment->appointment_ID)->firstOrFail();
        $this->get(route('admin.payments.show', $payment->payment_ID))
            ->assertOk()
            ->assertSee('Unpaid');

        $this->put(route('admin.payments.update', $payment->payment_ID), [
            ...$paymentData,
            'payment_method' => 'Cash',
            'payment_status' => 'Paid',
        ])->assertRedirect(route('admin.payments.index'));

        $this->delete(route('admin.payments.destroy', $payment->payment_ID))
            ->assertRedirect(route('admin.payments.index'));
        $this->delete(route('admin.appointments.destroy', $appointment->appointment_ID))
            ->assertRedirect(route('admin.appointments.index'));
        $this->delete(route('admin.rooms.destroy', $room->room_ID))
            ->assertRedirect(route('admin.rooms.index'));
        $this->delete(route('admin.doctors.destroy', $doctor->doctor_ID))
            ->assertRedirect(route('admin.doctors.index'));

        $this->assertDatabaseMissing('payments', ['payment_ID' => $payment->payment_ID]);
        $this->assertDatabaseMissing('appointments', ['appointment_ID' => $appointment->appointment_ID]);
        $this->assertDatabaseMissing('rooms', ['room_ID' => $room->room_ID]);
        $this->assertDatabaseMissing('doctors', ['doctor_ID' => $doctor->doctor_ID]);
    }

    public function test_profile_edit_changes_password_without_changing_user_role(): void
    {
        $user = User::factory()->create(['role' => 'User']);

        $this->actingAs($user)->put(route('profile.update'), [
            'firstName' => 'New',
            'lastName' => 'Name',
            'email' => $user->email,
            'password' => 'another-secure-password',
            'password_confirmation' => 'another-secure-password',
            'role' => 'Administrator',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('User', $user->role);
        $this->assertSame('New', $user->firstName);
        $this->assertTrue(Hash::check('another-secure-password', $user->password));
    }

    public function test_database_seeder_creates_demo_accounts_and_clinic_records(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@clinic.com', 'role' => 'Administrator']);
        $this->assertDatabaseHas('users', ['firstName' => 'Ephraim', 'lastName' => 'Bareje']);
        $this->assertDatabaseHas('users', ['firstName' => 'Leslie', 'lastName' => 'Rubia']);
        $this->assertDatabaseHas('doctors', ['firstName' => 'Immanuel', 'lastName' => 'Strange', 'specialization' => 'Dentist']);
        $this->assertDatabaseHas('doctors', ['firstName' => 'BomBom', 'lastName' => 'KwakKwak', 'specialization' => 'Dermatologist']);
        $this->assertDatabaseHas('rooms', ['room_number' => '404', 'room_type' => 'Dental Room']);
        $this->assertDatabaseHas('rooms', ['room_number' => '405', 'room_type' => 'Consultation Room']);
        $this->assertSame(2, Appointment::count());
        $this->assertSame(2, Payment::count());

        $patient = User::where('email', 'ephraim@clinic.com')->firstOrFail();
        $this->actingAs($patient)->get(route('appointments.index'))
            ->assertOk()
            ->assertSee('Paid')
            ->assertSee('₱850.00');
    }

    private function createDoctor(): Doctor
    {
        return Doctor::create([
            'firstName' => 'Alex',
            'lastName' => 'Doctor',
            'specialization' => 'General Practice',
            'contact_number' => '555-0100',
            'consultation_fee' => 500,
        ]);
    }

    private function createRoom(): Room
    {
        return Room::create([
            'room_number' => '101',
            'room_type' => 'Consultation Room',
            'status' => 'Available',
        ]);
    }

    private function createAppointment(User $patient, ?Doctor $doctor = null, ?Room $room = null): Appointment
    {
        $doctor ??= $this->createDoctor();
        $room ??= $this->createRoom();

        return Appointment::create([
            'user_ID' => $patient->user_ID,
            'doctor_ID' => $doctor->doctor_ID,
            'room_ID' => $room->room_ID,
            'appointment_date' => now()->addDays(3)->toDateString(),
            'appointment_time' => '10:30',
            'reason' => 'A routine check-up',
            'status' => 'Pending',
        ]);
    }
}
