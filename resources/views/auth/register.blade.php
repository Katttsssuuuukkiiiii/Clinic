@extends('layouts.app')

@section('title', 'Create account')

@section('content')
<div class="mx-auto max-w-2xl rounded-[2rem] bg-white p-8 shadow-card sm:p-12">
    <p class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-teal-600">Join Medora</p>
    <h1 class="text-3xl font-bold tracking-tight">Create your patient account</h1>
    <p class="mt-3 text-sm text-slate-500">A few details, then you can book your first visit.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
        @csrf
        <div>
            <label for="firstName" class="mb-2 block text-sm font-semibold">First name</label>
            <input id="firstName" name="firstName" value="{{ old('firstName') }}" required autocomplete="given-name" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
            @error('firstName')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="lastName" class="mb-2 block text-sm font-semibold">Last name</label>
            <input id="lastName" name="lastName" value="{{ old('lastName') }}" required autocomplete="family-name" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
            @error('lastName')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
            @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
            @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
        </div>
        <button class="mt-2 rounded-xl bg-teal-600 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-teal-700 sm:col-span-2">Create patient account</button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Already registered? <a href="{{ route('login') }}" class="font-semibold text-teal-700 hover:underline">Sign in</a></p>
</div>
@endsection
