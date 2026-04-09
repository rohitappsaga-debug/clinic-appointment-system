@props(['item', 'active'])

<aside class="w-64 bg-white border-r border-slate-200 flex flex-col fixed h-full z-50">
    <div class="p-6 flex items-center gap-3">
        <div class="bg-[#6320ee]/20 p-2 rounded-lg">
            <span class="material-symbols-outlined text-[#6320ee] text-2xl">medical_services</span>
        </div>
        <div>
            <h1 class="text-slate-900 text-lg font-bold leading-none">HealthCore</h1>
            <p class="text-slate-500 text-xs font-medium">Clinic Admin</p>
        </div>
    </div>
    
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        @foreach($menu as $menuItem)
            @if(!($menuItem['is_footer'] ?? false))
                @if(isset($menuItem['children']))
                    <x-sidebar.clinic-admin.dropdown :item="$menuItem" :active="$isActive($menuItem)" />
                @else
                    <x-sidebar.clinic-admin.item :item="$menuItem" :active="$isActive($menuItem)" />
                @endif
            @endif
        @endforeach

        @php
            $footerItems = array_filter($menu, fn($i) => $i['is_footer'] ?? false);
        @endphp

        @if(count($footerItems) > 0)
            <div class="pt-4 mt-4 border-t border-slate-200">
                @foreach($footerItems as $menuItem)
                    @if(isset($menuItem['children']))
                        <x-sidebar.clinic-admin.dropdown :item="$menuItem" :active="$isActive($menuItem)" />
                    @else
                        <x-sidebar.clinic-admin.item :item="$menuItem" :active="$isActive($menuItem)" />
                    @endif
                @endforeach
            </div>
        @endif
    </nav>

    <!-- User Profile (Simplified for now) -->
    <div class="p-4 border-t border-slate-100">
        <div class="flex items-center gap-3 px-2">
            <img alt="User" class="w-8 h-8 rounded-full" src="https://ui-avatars.com/api/?name=Clinic+Admin&background=0fbda6&color=fff"/>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-slate-900 truncate">Clinic Admin</p>
                <p class="text-[10px] text-slate-500 font-medium truncate">Senior Admin</p>
            </div>
        </div>
    </div>
</aside>
