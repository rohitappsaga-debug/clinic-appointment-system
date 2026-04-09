@props(['item', 'active'])

@if(isset($item['method']) && strtoupper($item['method']) === 'POST')
    <form method="POST" action="{{ route($item['route']) }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg {{ $active ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'text-slate-600 hover:bg-slate-100' }} transition-colors group">
            <span class="material-symbols-outlined text-xl group-hover:text-red-500">{{ $item['icon'] }}</span>
            <span class="text-sm font-medium group-hover:text-red-500">{{ $item['label'] }}</span>
        </button>
    </form>
@else
    <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ $active ? 'bg-[#6320ee] text-white shadow-lg shadow-[#6320ee]/20' : 'text-slate-600 hover:bg-slate-100' }} transition-colors" 
       href="{{ route($item['route']) }}"
       wire:navigate>
        <span class="material-symbols-outlined text-xl">{{ $item['icon'] }}</span>
        <span class="text-sm font-medium">{{ $item['label'] }}</span>
    </a>
@endif
