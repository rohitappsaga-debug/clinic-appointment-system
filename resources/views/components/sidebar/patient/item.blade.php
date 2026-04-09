@props(['item', 'active'])

@php
    $routeName = $item['route'] ?? '#';
    $hasRoute = Route::has($routeName);
@endphp

@if(isset($item['method']) && strtoupper($item['method']) === 'POST')
    <form method="POST" action="{{ $hasRoute ? route($routeName) : '#' }}">
        @csrf
        <button type="submit" class="w-full flex flex-col items-center {{ $active ? 'text-indigo-600' : 'text-slate-400 hover:text-red-500' }} transition-colors group">
            <span class="material-symbols-outlined group-hover:text-red-500">{{ $item['icon'] }}</span>
            <span class="text-[10px] font-bold mt-1 group-hover:text-red-500">{{ $item['label'] }}</span>
        </button>
    </form>
@else
    <a href="{{ $hasRoute ? route($routeName) : '#' }}" 
       class="flex flex-col items-center {{ $active ? 'text-indigo-600' : 'text-slate-400 hover:text-indigo-400' }} transition-colors"
       wire:navigate>
        <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
        <span class="text-[10px] font-bold mt-1">{{ $item['label'] }}</span>
    </a>
@endif
