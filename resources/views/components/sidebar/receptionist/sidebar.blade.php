@props(['item', 'active'])

<aside class="w-64 bg-amber-900 text-white flex flex-col fixed h-full z-50">
    <div class="p-6 flex items-center gap-3">
        <div class="bg-amber-500 p-2 rounded-lg text-white">
            <span class="material-symbols-outlined">concierge</span>
        </div>
        <span class="text-xl font-bold">ClinicFlow</span>
    </div>
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <div class="text-amber-500 text-[10px] font-bold uppercase tracking-wider px-2 mb-2">Front Desk</div>
        @foreach($menu as $menuItem)
            <x-sidebar.receptionist.item :item="$menuItem" :active="$isActive($menuItem)" />
        @endforeach
    </nav>
    <div class="p-4 border-t border-amber-800">
        <div class="flex items-center gap-3 px-2">
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-xs font-bold">R</div>
            <div class="overflow-hidden">
                <div class="text-sm font-semibold truncate leading-none">Receptionist</div>
                <div class="text-[10px] text-amber-400 mt-1">Front Desk</div>
            </div>
        </div>
    </div>
</aside>
