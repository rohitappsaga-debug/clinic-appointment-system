@props(['item', 'active'])

@if(isset($item['method']) && strtoupper($item['method']) === 'POST')
    <form method="POST" action="{{ route($item['route']) }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-200 group {{ $active ? 'bg-[#6320ee]-light text-[#6320ee]' : 'text-slate-500 hover:bg-slate-50' }}">
            <span class="material-symbols-outlined text-2xl {{ $active ? '' : 'text-slate-400 group-hover:text-red-500 transition-colors' }}">
                {{ $item['icon'] }}
            </span>
            <span class="text-[15px] font-semibold group-hover:text-red-500">{{ $item['label'] }}</span>
        </button>
    </form>
@else
    <a class="flex items-center gap-4 px-4 py-3 rounded-2xl transition-all duration-200 group {{ $active ? 'bg-[#6320ee]-light text-[#6320ee]' : 'text-slate-500 hover:bg-slate-50' }}" 
       href="{{ route($item['route']) }}" 
       wire:navigate>
        <span class="material-symbols-outlined text-2xl {{ $active ? '' : 'text-slate-400 group-hover:text-[#6320ee] transition-colors' }}">
            {{ $item['icon'] }}
        </span>
        <span class="text-[15px] font-semibold">{{ $item['label'] }}</span>
    </a>
@endif
