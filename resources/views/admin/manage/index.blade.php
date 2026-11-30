@extends('layouts.app')

@section('title', $title.' management')

@section('content')
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-bold uppercase tracking-[.2em] text-teal-600">Administration</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight">{{ $title }} management</h1>
        <p class="mt-2 text-sm text-slate-500">Review and manage clinic {{ strtolower($title) }} records.</p>
    </div>
    <a href="{{ route('admin.'.$slug.'.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white hover:bg-teal-700"><span class="text-lg">+</span> Add {{ strtolower($title) }}</a>
</div>

<div class="mt-8 overflow-hidden rounded-[1.75rem] bg-white shadow-card">
    @if($items->isEmpty())
        <div class="px-6 py-16 text-center">
            <h2 class="text-lg font-bold">No {{ strtolower($title) }} records yet</h2>
            <p class="mt-2 text-sm text-slate-500">Add the first record to get started.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        @foreach($columns as $column)<th class="px-6 py-4">{{ $column['label'] }}</th>@endforeach
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rows as $row)
                        <tr>
                            @foreach($row['cells'] as $cell)<td class="px-6 py-5">{{ $cell }}</td>@endforeach
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <a href="{{ route('admin.'.$slug.'.show', $row['id']) }}" class="font-semibold text-slate-600 hover:underline">View</a>
                                <a href="{{ route('admin.'.$slug.'.edit', $row['id']) }}" class="font-semibold text-teal-700 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.'.$slug.'.destroy', $row['id']) }}" class="ml-4 inline" onsubmit="return confirm('Delete this record? Linked appointments and payments may also be removed.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-semibold text-rose-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $items->links() }}</div>
    @endif
</div>
@endsection
