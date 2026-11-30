@extends('layouts.app')

@section('title', 'My appointments')

@section('content')
<div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Patient portal</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Your appointments</h1>
        <p class="mt-2 text-sm text-slate-500">Hello {{ auth()->user()->firstName }}, here's your visit schedule and payment status.</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-700"><span class="text-lg">+</span> Book an appointment</a>
</div>

<div class="mt-8 overflow-hidden rounded-[1.75rem] bg-white shadow-card">
    @if($appointments->isEmpty())
        <div class="px-6 py-16 text-center">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-2xl text-teal-700">♡</div>
            <h2 class="mt-4 text-lg font-bold">No visits scheduled yet</h2>
            <p class="mt-2 text-sm text-slate-500">Choose a specialist and request your first appointment.</p>
            <a href="{{ route('appointments.create') }}" class="mt-5 inline-flex rounded-xl bg-teal-600 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-700">Find a time</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-400">
                    <tr><th class="px-6 py-4">Visit</th><th class="px-6 py-4">Date & time</th><th class="px-6 py-4">Room</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Payment</th><th class="px-6 py-4"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($appointments as $appointment)
                        <tr class="align-top">
                            <td class="px-6 py-5">
                                <p class="font-bold">Dr. {{ $appointment->doctor->firstName }} {{ $appointment->doctor->lastName }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $appointment->doctor->specialization }}</p>
                                <p class="mt-2 max-w-xs text-xs leading-5 text-slate-400">{{ $appointment->reason }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="font-semibold">{{ \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('M j, Y') }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ substr($appointment->appointment_time, 0, 5) }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <p class="font-semibold">Room {{ $appointment->room->room_number }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $appointment->room->room_type }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $appointment->status === 'Approved' ? 'bg-emerald-50 text-emerald-700' : ($appointment->status === 'Pending' ? 'bg-amber-50 text-amber-700' : ($appointment->status === 'Cancelled' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600')) }}">{{ $appointment->status }}</span>
                            </td>
                            <td class="px-6 py-5">
                                @forelse($appointment->payments as $payment)
                                    <p class="font-semibold">₱{{ number_format((float) $payment->amount, 2) }}</p>
                                    <span class="mt-1 inline-block text-xs {{ $payment->payment_status === 'Paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $payment->payment_status }} · {{ $payment->payment_method }}</span>
                                @empty
                                    <span class="text-xs text-slate-400">No payment recorded</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                @if(in_array($appointment->status, ['Pending', 'Approved'], true))
                                    <form method="POST" action="{{ route('appointments.cancel', $appointment->appointment_ID) }}" onsubmit="return confirm('Cancel this appointment?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-xs font-bold text-rose-600 hover:text-rose-800">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
