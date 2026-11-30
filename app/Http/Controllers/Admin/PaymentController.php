<?php

namespace App\Http\Controllers\Admin;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Model;

class PaymentController extends ClinicResourceController
{
    protected function slug(): string
    {
        return 'payments';
    }

    protected function title(): string
    {
        return 'Payment';
    }

    protected function modelClass(): string
    {
        return Payment::class;
    }

    protected function relations(): array
    {
        return ['appointment.user', 'appointment.doctor'];
    }

    protected function rules(?Model $item = null): array
    {
        return [
            'appointment_ID' => ['required', 'integer', 'exists:appointments,appointment_ID'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:255'],
            'payment_status' => ['required', 'in:Paid,Unpaid,Partial'],
        ];
    }

    protected function fields(?Model $item = null): array
    {
        return [
            ['name' => 'appointment_ID', 'label' => 'Appointment', 'type' => 'select', 'options' => Appointment::with(['user', 'doctor'])->latest()->get()->map(fn (Appointment $appointment) => ['value' => $appointment->appointment_ID, 'label' => $appointment->user->firstName.' '.$appointment->user->lastName.' · Dr. '.$appointment->doctor->firstName.' '.$appointment->doctor->lastName.' · '.$appointment->appointment_date])->all()],
            ['name' => 'amount', 'label' => 'Amount (₱)', 'type' => 'number', 'step' => '0.01', 'min' => '0'],
            ['name' => 'payment_date', 'label' => 'Payment date', 'type' => 'date'],
            ['name' => 'payment_method', 'label' => 'Payment method', 'type' => 'text'],
            ['name' => 'payment_status', 'label' => 'Payment status', 'type' => 'select', 'options' => ['Paid', 'Unpaid', 'Partial']],
        ];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Patient', 'value' => fn (Payment $payment) => $payment->appointment->user->firstName.' '.$payment->appointment->user->lastName],
            ['label' => 'Appointment', 'value' => fn (Payment $payment) => $payment->appointment->appointment_date.' · '.substr($payment->appointment->appointment_time, 0, 5)],
            ['label' => 'Amount', 'value' => fn (Payment $payment) => '₱'.number_format((float) $payment->amount, 2)],
            ['label' => 'Date', 'value' => fn (Payment $payment) => $payment->payment_date],
            ['label' => 'Method', 'value' => fn (Payment $payment) => $payment->payment_method],
            ['label' => 'Status', 'value' => fn (Payment $payment) => $payment->payment_status],
        ];
    }
}
