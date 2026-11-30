@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<section class="grid overflow-hidden rounded-[2rem] bg-white shadow-card lg:grid-cols-[1.05fr_.95fr]">
    <div class="p-8 sm:p-12 lg:p-16">
        <div class="inline-flex items-center gap-2 rounded-full bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-700">
            <span class="h-2 w-2 rounded-full bg-teal-500"></span> A calmer way to care
        </div>
        <h1 class="mt-7 max-w-xl text-4xl font-bold leading-[1.12] tracking-tight sm:text-5xl">Good health starts with a <span class="text-teal-600">good connection.</span></h1>
        <p class="mt-5 max-w-lg text-base leading-7 text-slate-500">Find trusted specialists, book a visit that fits your day, and keep your care journey organized with Medora Clinic.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="rounded-xl bg-teal-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-teal-700">Book your first visit <span class="ml-2">→</span></a>
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 px-6 py-3.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Patient sign in</a>
        </div>
        <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 border-t border-slate-100 pt-6 text-sm">
            <div><p class="font-bold text-ink">Specialists</p><p class="mt-1 text-xs text-slate-400">Care from experienced doctors</p></div>
            <div><p class="font-bold text-ink">Easy scheduling</p><p class="mt-1 text-xs text-slate-400">Choose a time that suits you</p></div>
            <div><p class="font-bold text-ink">One simple portal</p><p class="mt-1 text-xs text-slate-400">Your visits, all in one place</p></div>
        </div>
    </div>
    <div class="relative flex min-h-[380px] items-center justify-center overflow-hidden bg-[#e7f4f1] p-8 sm:p-12">
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-teal-100"></div>
        <div class="absolute -bottom-28 -left-20 h-80 w-80 rounded-full bg-white/70"></div>
        <div class="relative w-full max-w-sm">
            <div class="rounded-[2rem] bg-white p-6 shadow-[0_24px_70px_rgba(23,43,58,.12)]">
                <div class="flex items-center justify-between">
                    <div><p class="text-xs font-semibold uppercase tracking-wider text-teal-600">Care, connected</p><p class="mt-1 text-lg font-bold">Your next visit</p></div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-teal-50 text-xl text-teal-700">✚</span>
                </div>
                <div class="mt-6 rounded-2xl bg-mist p-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#dcece8] font-bold text-teal-700">DR</div>
                        <div><p class="text-sm font-bold">Your specialist</p><p class="mt-1 text-xs text-slate-500">Personalized clinic care</p></div>
                    </div>
                    <div class="mt-5 flex items-center justify-between border-t border-slate-200 pt-4 text-xs">
                        <span class="text-slate-500">Simple appointment requests</span>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">Pending</span>
                    </div>
                </div>
                <div class="mt-4 flex gap-3">
                    <div class="flex-1 rounded-xl bg-teal-50 p-3"><p class="text-[10px] font-bold uppercase tracking-wider text-teal-700">Plan</p><p class="mt-1 text-xs font-semibold text-ink">Choose your visit</p></div>
                    <div class="flex-1 rounded-xl bg-blue-50 p-3"><p class="text-[10px] font-bold uppercase tracking-wider text-blue-700">Connect</p><p class="mt-1 text-xs font-semibold text-ink">Meet your doctor</p></div>
                </div>
            </div>
            <div class="absolute -bottom-6 -left-5 rounded-2xl bg-ink px-4 py-3 text-white shadow-lg sm:-left-10">
                <p class="text-xs font-semibold text-slate-300">A better care experience</p>
                <p class="mt-1 text-sm font-bold">Starts right here</p>
            </div>
        </div>
    </div>
</section>
<section class="mt-8 grid gap-4 sm:grid-cols-3">
    <article class="rounded-2xl border border-slate-200 bg-white p-5"><span class="text-lg text-teal-600">01</span><h2 class="mt-3 font-bold">Choose your specialist</h2><p class="mt-2 text-sm leading-6 text-slate-500">Browse the clinic's doctors and find the right care for you.</p></article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5"><span class="text-lg text-teal-600">02</span><h2 class="mt-3 font-bold">Request a convenient time</h2><p class="mt-2 text-sm leading-6 text-slate-500">Select a date, available room and appointment time in moments.</p></article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5"><span class="text-lg text-teal-600">03</span><h2 class="mt-3 font-bold">Keep track of everything</h2><p class="mt-2 text-sm leading-6 text-slate-500">Review appointment approvals and payment details from your portal.</p></article>
</section>
@endsection
