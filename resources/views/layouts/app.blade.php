<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Medora Clinic') · Medora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#172b3a',
                        teal: { 50: '#effaf8', 100: '#d8f3ee', 500: '#189883', 600: '#117d6c', 700: '#116355' },
                        mist: '#f5f8fa'
                    },
                    boxShadow: { card: '0 12px 35px rgba(23, 43, 58, .06)' }
                }
            }
        };
    </script>
</head>
<body class="min-h-screen bg-mist text-ink antialiased">
@php($isAdmin = auth()->check() && auth()->user()->role === 'Administrator')
<header class="border-b border-slate-200/80 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 lg:px-8">
        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-teal-600 text-lg font-bold text-white">+</span>
            <span>
                <span class="block text-lg font-bold tracking-tight">Medora</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[.2em] text-slate-400">Clinic care, made simple</span>
            </span>
        </a>
        @auth
            <nav class="order-3 flex w-full flex-wrap items-center gap-1 border-t border-slate-100 pt-3 text-sm font-medium md:order-2 md:w-auto md:border-0 md:pt-0">
                @if($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Overview</a>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('admin.appointments.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Appointments</a>
                    <a href="{{ route('admin.doctors.index') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('admin.doctors.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Doctors</a>
                    <a href="{{ route('admin.rooms.index') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('admin.rooms.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Rooms</a>
                    <a href="{{ route('admin.payments.index') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('admin.payments.*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Payments</a>
                @else
                    <a href="{{ route('appointments.index') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('appointments.index') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">My appointments</a>
                    <a href="{{ route('appointments.create') }}" class="rounded-xl px-3 py-2 {{ request()->routeIs('appointments.create') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Book a visit</a>
                @endif
            </nav>
            <div class="order-2 flex items-center gap-3 md:order-3">
                <a href="{{ route('profile.edit') }}" class="hidden text-right sm:block">
                    <span class="block text-sm font-semibold">{{ auth()->user()->firstName }} {{ auth()->user()->lastName }}</span>
                    <span class="block text-xs text-slate-400">{{ $isAdmin ? 'Administrator' : 'Patient' }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">Sign out</button>
                </form>
            </div>
        @else
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Sign in</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">Create account</a>
            </div>
        @endauth
    </div>
</header>

<main class="mx-auto max-w-7xl px-5 py-8 lg:px-8 lg:py-10">
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100">✓</span>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>
<footer class="mx-auto max-w-7xl px-5 pb-8 text-xs text-slate-400 lg:px-8">
    <div class="border-t border-slate-200 pt-5">Medora Clinic · Thoughtful care for every visit</div>
</footer>
</body>
</html>
