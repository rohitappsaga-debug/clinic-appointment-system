@props(['item', 'active'])

@if(isset($item['method']) && strtoupper($item['method']) === 'POST')
    <form method="POST" action="{{ route($item['route']) }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ $active ? 'bg-amber-600 text-white' : 'text-amber-100 hover:bg-amber-800/50' }} group">
            <span class="material-symbols-outlined text-xl group-hover:text-red-400">{{ $item['icon'] }}</span>
            <span class="font-medium text-sm group-hover:text-red-400">{{ $item['label'] }}</span>
        </button>
    </form>
@else
    <a href="{{ route($item['route']) }}" 
       class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ $active ? 'bg-amber-600 text-white' : 'text-amber-100 hover:bg-amber-800/50' }}"
       wire:navigate>
        <span class="material-symbols-outlined text-xl">{{ $item['icon'] }}</span>
        <span class="font-medium text-sm">{{ $item['label'] }}</span>
    </a>
@endif
