@extends('layouts.app')

@section('title', ($item ? 'Edit ' : 'Add ').$title)

@section('content')
<div class="mx-auto max-w-3xl">
    <a href="{{ route('admin.'.$slug.'.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">← {{ $title }} management</a>
    <div class="mt-5 rounded-[1.75rem] bg-white p-7 shadow-card sm:p-10">
        <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Clinic records</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $item ? 'Edit' : 'Add' }} {{ $title }}</h1>
        <form method="POST" action="{{ $item ? route('admin.'.$slug.'.update', $item->getKey()) : route('admin.'.$slug.'.store') }}" class="mt-8 space-y-5">
            @csrf
            @if($item)@method('PUT')@endif
            @foreach($fields as $field)
                @php($fieldValue = old($field['name'], $item ? data_get($item, $field['name']) : ''))
                <div>
                    <label for="{{ $field['name'] }}" class="mb-2 block text-sm font-semibold">{{ $field['label'] }}</label>
                    @if($field['type'] === 'select')
                        <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                            <option value="">Choose {{ strtolower($field['label']) }}</option>
                            @foreach($field['options'] as $option)
                                @php($optionValue = is_array($option) ? $option['value'] : $option)
                                @php($optionLabel = is_array($option) ? $option['label'] : $option)
                                <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @elseif($field['type'] === 'textarea')
                        <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="3" required maxlength="255" class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">{{ $fieldValue }}</textarea>
                    @else
                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" value="{{ $fieldValue }}" required @if(isset($field['step'])) step="{{ $field['step'] }}" @endif @if(isset($field['min'])) min="{{ $field['min'] }}" @endif class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-100">
                    @endif
                    @error($field['name'])<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('admin.'.$slug.'.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</a>
                <button class="rounded-xl bg-teal-600 px-6 py-3 text-sm font-bold text-white hover:bg-teal-700">{{ $item ? 'Save changes' : 'Create '.$title }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
