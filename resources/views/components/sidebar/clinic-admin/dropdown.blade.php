@props(['item', 'active'])

<div x-data="{ open: {{ $active ? 'true' : 'false' }} }" class="space-y-1">
    <button @click="open = !open" 
            class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg transition-colors {{ $active ? 'bg-[#6320ee]/10 text-[#6320ee]' : 'text-slate-600 hover:bg-slate-100' }}">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-xl">{{ $item['icon'] }}</span>
            <span class="text-sm font-medium">{{ $item['label'] }}</span>
        </div>
        <span class="material-symbols-outlined text-sm transition-transform duration-200" :class="{ 'rotate-180': open }">
            expand_more
        </span>
    </button>
    
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="pl-10 space-y-1">
        @foreach($item['children'] as $child)
            <a class="block py-1.5 text-xs font-medium transition-colors {{ request()->routeIs($child['active'] ?? '') ? 'text-[#6320ee]' : 'text-slate-500 hover:text-slate-900' }}" 
               href="{{ route($child['route']) }}" 
               wire:navigate>
                {{ $child['label'] }}
            </a>
        @endforeach
    </div>
</div>
