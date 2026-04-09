@props(['item', 'active'])

<aside class="w-72 border-r border-slate-100 bg-white dark:bg-background-dark flex flex-col shrink-0">
    <!-- Logo Section -->
    <div class="px-8 py-10 flex items-center gap-4">
        <div class="bg-[#6320ee] rounded-2xl size-12 flex items-center justify-center text-white shadow-xl shadow-[#6320ee]/30">
            <span class="material-symbols-outlined text-3xl" style="font-variation-settings: 'FILL' 0, 'wght' 300">medical_services</span>
        </div>
        <div>
            <h1 class="text-xl font-black tracking-tight text-slate-800 dark:text-white leading-none uppercase">Super Admin</h1>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-6 space-y-2 overflow-y-auto">
        @foreach($menu as $menuItem)
            @if(!($menuItem['is_footer'] ?? false))
                @if(isset($menuItem['children']))
                    <x-sidebar.super-admin.dropdown :item="$menuItem" :active="$isActive($menuItem)" />
                @else
                    <x-sidebar.super-admin.item :item="$menuItem" :active="$isActive($menuItem)" />
                @endif
            @endif
        @endforeach

        @php
            $footerItems = array_filter($menu, fn($i) => $i['is_footer'] ?? false);
        @endphp

        @if(count($footerItems) > 0)
            <div class="pt-6 mt-6 border-t border-slate-50">
                @foreach($footerItems as $menuItem)
                    @if(isset($menuItem['children']))
                        <x-sidebar.super-admin.dropdown :item="$menuItem" :active="$isActive($menuItem)" />
                    @else
                        <x-sidebar.super-admin.item :item="$menuItem" :active="$isActive($menuItem)" />
                    @endif
                @endforeach
            </div>
        @endif
    </nav>

    <!-- User Profile Section -->
    <div class="p-6">
        <div class="flex items-center gap-4 px-4 py-4 rounded-3xl bg-slate-50 dark:bg-[#6320ee]/5">
            <div class="size-11 rounded-full bg-cover bg-center border-2 border-white shadow-sm" style='background-image: url("https://ui-avatars.com/api/?name=Super+Admin&background=10b77f&color=fff")'></div>
            <div class="overflow-hidden">
                <p class="text-[14px] font-bold truncate text-slate-800 dark:text-slate-100 leading-tight">Super Admin</p>
                <p class="text-[11px] text-slate-400 font-bold truncate tracking-tight uppercase">System Management</p>
            </div>
        </div>
    </div>
</aside>
