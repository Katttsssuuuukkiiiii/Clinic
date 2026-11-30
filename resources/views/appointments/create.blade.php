@extends('layouts.app')

@section('title', 'Book an appointment')

@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('appointments.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">← Your appointments</a>
    <div class="mt-4 grid overflow-hidden rounded-[2rem] bg-white shadow-card lg:grid-cols-[.8fr_1.2fr]">
        <aside class="bg-ink p-8 text-white sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-200">Book a visit</p>
            <h1 class="mt-4 text-3xl font-bold leading-tight">Let's find the right care for you.</h1>
            <p class="mt-4 text-sm leading-6 text-slate-300">Choose a specialist, room and time that work for you. Your request will be sent to the clinic for approval.</p>
            <div class="mt-10 space-y-4 text-sm text-slate-200">
                <p class="flex gap-3"><span class="text-teal-300">01</span> Select a doctor</p>
                <p class="flex gap-3"><span class="text-teal-300">02</span> Pick a date and time</p>
                <p class="flex gap-3"><span class="text-teal-300">03</span> Clinic confirms your visit</p>
            </div>
        </aside>
        <form method="POST" action="{{ route('appointments.store') }}" class="space-y-5 p-7 sm:p-10">
            @csrf
            <div>
                <label for="doctor_ID" class="mb-2 block text-sm font-semibold">Doctor</label>
                <select id="doctor_ID" name="doctor_ID" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                    <option value="">Select a specialist</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->doctor_ID }}" @selected(old('doctor_ID') == $doctor->doctor_ID)>Dr. {{ $doctor->firstName }} {{ $doctor->lastName }} — {{ $doctor->specialization }}</option>
                    @endforeach
                </select>
                @error('doctor_ID')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="room_ID" class="mb-2 block text-sm font-semibold">Available room</label>
                <select id="room_ID" name="room_ID" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                    <option value="">Select a room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->room_ID }}" @selected(old('room_ID') == $room->room_ID)>Room {{ $room->room_number }} — {{ $room->room_type }}</option>
                    @endforeach
                </select>
                @if($rooms->isEmpty())<p class="mt-2 text-xs text-amber-700">There are no rooms available right now.</p>@endif
                @error('room_ID')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="appointment_date" class="mb-2 block text-sm font-semibold">Date</label>
                    <input id="appointment_date" name="appointment_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('appointment_date') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                    @error('appointment_date')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="appointment_time" class="mb-2 block text-sm font-semibold">Time</label>
                    <input id="appointment_time" name="appointment_time" type="time" value="{{ old('appointment_time') }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                    @error('appointment_time')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="reason" class="mb-2 block text-sm font-semibold">What would you like help with?</label>
                <textarea id="reason" name="reason" rows="3" maxlength="255" required placeholder="Briefly describe the reason for your visit" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">{{ old('reason') }}</textarea>
                @error('reason')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button @disabled($doctors->isEmpty() || $rooms->isEmpty()) class="w-full rounded-xl bg-teal-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-50">Request appointment</button>
            <p class="text-center text-xs text-slate-400">Your appointment is pending until the clinic approves it.</p>
        </form>
    </div>
</div>
@endsection
