@props(['item', 'active'])

@if(isset($item['method']) && strtoupper($item['method']) === 'POST')
    <form method="POST" action="{{ route($item['route']) }}">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ $active ? 'sidebar-active rounded-r-none' : 'text-slate-600 hover:bg-slate-100/50 hover:translate-x-1' }}">
            <span class="material-symbols-outlined text-[20px] {{ $active ? 'text-[#6320ee]' : 'text-slate-400 group-hover:text-red-500' }} transition-colors" style="{{ $active ? 'font-variation-settings: \'FILL\' 1;' : 'font-variation-settings: \'FILL\' 0;' }}">
                {{ $item['icon'] }}
            </span>
            <span class="text-xs {{ $active ? 'font-black' : 'font-semibold' }} group-hover:text-red-500">{{ $item['label'] }}</span>
        </button>
    </form>
@else
    <a class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 group {{ $active ? 'sidebar-active rounded-r-none' : 'text-slate-600 hover:bg-slate-100/50 hover:translate-x-1' }}" 
       href="{{ route($item['route']) }}"
       wire:navigate>
        <span class="material-symbols-outlined text-[20px] {{ $active ? 'text-[#6320ee]' : 'text-slate-400 group-hover:text-[#6320ee]' }} transition-colors" 
              style="{{ $active ? 'font-variation-settings: \'FILL\' 1;' : 'font-variation-settings: \'FILL\' 0;' }}">
            {{ $item['icon'] }}
        </span>
        <span class="text-xs {{ $active ? 'font-black' : 'font-semibold' }}">{{ $item['label'] }}</span>
    </a>
@endif
