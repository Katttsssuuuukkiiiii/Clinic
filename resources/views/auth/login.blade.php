@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<div class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-card lg:grid-cols-[1fr_.85fr]">
    <section class="p-8 sm:p-12 lg:p-14">
        <p class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-teal-600">Welcome back</p>
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Sign in to your care</h1>
        <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">Manage appointments and keep your clinic visits in one place.</p>
        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
                @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-100">
                @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <button class="w-full rounded-xl bg-teal-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">Sign in</button>
        </form>
        <p class="mt-6 text-center text-sm text-slate-500">New to Medora? <a href="{{ route('register') }}" class="font-semibold text-teal-700 hover:underline">Create an account</a></p>
    </section>
    <aside class="hidden flex-col justify-between bg-ink p-10 text-white lg:flex">
        <div>
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-2xl">✚</div>
            <h2 class="mt-14 text-3xl font-semibold leading-tight">Your health deserves a little more ease.</h2>
            <p class="mt-4 leading-7 text-slate-300">Book the right specialist, find your appointment details, and stay up to date from one calm, simple space.</p>
        </div>
        <p class="text-sm text-slate-400">Care that fits your day.</p>
    </aside>
</div>
@endsection
