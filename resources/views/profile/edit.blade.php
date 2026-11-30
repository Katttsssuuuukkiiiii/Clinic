@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-7">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Account settings</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">Your profile</h1>
        <p class="mt-2 text-sm text-slate-500">Keep your contact details current. Leave the password fields blank to keep your current password.</p>
    </div>
    <form method="POST" action="{{ route('profile.update') }}" class="rounded-[2rem] bg-white p-7 shadow-card sm:p-10">
        @csrf
        @method('PUT')
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="firstName" class="mb-2 block text-sm font-semibold">First name</label>
                <input id="firstName" name="firstName" value="{{ old('firstName', auth()->user()->firstName) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                @error('firstName')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="lastName" class="mb-2 block text-sm font-semibold">Last name</label>
                <input id="lastName" name="lastName" value="{{ old('lastName', auth()->user()->lastName) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                @error('lastName')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="my-8 border-t border-slate-100"></div>
        <h2 class="font-bold">Change password</h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold">New password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
            </div>
        </div>
        <div class="mt-8 flex justify-end">
            <button class="rounded-xl bg-teal-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-teal-700">Save changes</button>
        </div>
    </form>
</div>
@endsection
