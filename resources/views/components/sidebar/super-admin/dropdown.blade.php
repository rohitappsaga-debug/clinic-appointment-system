@props(['item', 'active'])

<div x-data="{ open: {{ $active ? 'true' : 'false' }} }" class="space-y-1">
    <button @click="open = !open" 
            class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all duration-200 group {{ $active ? 'bg-[#6320ee]-light text-[#6320ee]' : 'text-slate-500 hover:bg-slate-50' }}">
        <div class="flex items-center gap-4">
            <span class="material-symbols-outlined text-2xl {{ $active ? '' : 'text-slate-400 group-hover:text-[#6320ee] transition-colors' }}">
                {{ $item['icon'] }}
            </span>
            <span class="text-[15px] font-semibold">{{ $item['label'] }}</span>
        </div>
        <span class="material-symbols-outlined text-xl transition-transform duration-200" :class="{ 'rotate-180': open }">
            expand_more
        </span>
    </button>
    
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="pl-12 space-y-1">
        @foreach($item['children'] as $child)
            <a class="block py-2 text-[14px] font-medium transition-colors {{ request()->routeIs($child['active'] ?? '') ? 'text-[#6320ee]' : 'text-slate-400 hover:text-slate-600' }}" 
               href="{{ route($child['route']) }}" 
               wire:navigate>
                {{ $child['label'] }}
            </a>
        @endforeach
    </div>
</div>
