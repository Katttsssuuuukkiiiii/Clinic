@extends('layouts.app')

@section('title', $title.' details')

@section('content')
<div class="mx-auto max-w-3xl">
    <a href="{{ route('admin.'.$slug.'.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">← {{ $title }} management</a>
    <div class="mt-5 overflow-hidden rounded-[1.75rem] bg-white shadow-card">
        <div class="border-b border-slate-100 px-7 py-6 sm:px-9">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Clinic record</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $title }} details</h1>
            <p class="mt-2 text-sm text-slate-500">Record #{{ $item->getKey() }}</p>
        </div>
        <dl class="grid gap-px bg-slate-100 sm:grid-cols-2">
            @foreach($details as $detail)
                <div class="bg-white px-7 py-5 sm:px-9">
                    <dt class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $detail['label'] }}</dt>
                    <dd class="mt-2 text-sm font-semibold text-ink">{{ $detail['value'] }}</dd>
                </div>
            @endforeach
        </dl>
        <div class="flex justify-end gap-3 border-t border-slate-100 px-7 py-5 sm:px-9">
            <a href="{{ route('admin.'.$slug.'.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Back to list</a>
            <a href="{{ route('admin.'.$slug.'.edit', $item->getKey()) }}" class="rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white hover:bg-teal-700">Edit {{ $title }}</a>
        </div>
    </div>
</div>
@endsection
