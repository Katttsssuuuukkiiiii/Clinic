@extends('layouts.app')

@section('title', 'Clinic overview')

@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Clinic operations</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Good day, {{ auth()->user()->firstName }}.</h1>
        <p class="mt-2 text-sm text-slate-500">A clear view of today's clinic activity and patient visits.</p>
    </div>
    <a href="{{ route('admin.appointments.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Manage appointments →</a>
</div>

<section class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($stats as $stat)
        <article class="rounded-2xl bg-white p-5 shadow-card">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ ['blue' => 'bg-blue-50 text-blue-700', 'violet' => 'bg-violet-50 text-violet-700', 'emerald' => 'bg-emerald-50 text-emerald-700', 'amber' => 'bg-amber-50 text-amber-700'][$stat['tone']] }} text-lg">{{ $stat['icon'] }}</span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight">{{ $stat['value'] }}</p>
        </article>
    @endforeach
</section>

<section class="mt-9 overflow-hidden rounded-[1.75rem] bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-5">
        <div>
            <h2 class="text-lg font-bold">Recent appointments</h2>
            <p class="mt-1 text-xs text-slate-500">Patient, care team, room and payment overview</p>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="text-sm font-bold text-teal-700 hover:underline">View all</a>
    </div>
    @if($appointments->isEmpty())
        <p class="px-6 py-14 text-center text-sm text-slate-500">No appointments have been booked yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr><th class="px-6 py-4">Patient</th><th class="px-6 py-4">Doctor</th><th class="px-6 py-4">Room</th><th class="px-6 py-4">Date & time</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Payment details</th><th class="px-6 py-4"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($appointments as $appointment)
                        <tr class="align-top">
                            <td class="px-6 py-5 font-semibold">{{ $appointment->user->firstName }} {{ $appointment->user->lastName }}</td>
                            <td class="px-6 py-5">
                                <p class="font-semibold">Dr. {{ $appointment->doctor->firstName }} {{ $appointment->doctor->lastName }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $appointment->doctor->specialization }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <p class="font-semibold">{{ $appointment->room->room_number }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $appointment->room->room_type }}</p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-5">
                                <p class="font-semibold">{{ \Illuminate\Support\Carbon::parse($appointment->appointment_date)->format('M j, Y') }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ substr($appointment->appointment_time, 0, 5) }}</p>
                            </td>
                            <td class="px-6 py-5"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $appointment->status === 'Approved' ? 'bg-emerald-50 text-emerald-700' : ($appointment->status === 'Pending' ? 'bg-amber-50 text-amber-700' : ($appointment->status === 'Cancelled' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-600')) }}">{{ $appointment->status }}</span></td>
                            <td class="px-6 py-5">
                                @forelse($appointment->payments as $payment)
                                    <p class="font-semibold">₱{{ number_format((float) $payment->amount, 2) }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $payment->payment_method }} · {{ $payment->payment_date }}</p>
                                    <p class="text-xs font-semibold {{ $payment->payment_status === 'Paid' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $payment->payment_status }}</p>
                                @empty
                                    <span class="text-xs text-slate-400">Not recorded</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-6 py-5"><a href="{{ route('admin.appointments.edit', $appointment->appointment_ID) }}" class="font-semibold text-teal-700 hover:underline">Manage</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $appointments->links() }}</div>
    @endif
</section>
@endsection
