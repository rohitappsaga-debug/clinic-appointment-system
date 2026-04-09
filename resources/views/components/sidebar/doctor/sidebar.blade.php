<aside class="w-64 flex-shrink-0 bg-white border-r border-slate-200 flex flex-col fixed h-full z-50">
    <div class="p-6 flex items-center gap-3 mb-4">
        <div class="bg-[#6320ee]/10 text-[#6320ee] p-2.5 rounded-xl">
            <span class="material-symbols-outlined block text-2xl">medical_services</span>
        </div>
        <div>
            <h1 class="text-slate-900 font-bold text-lg leading-tight">MedCenter</h1>
            <p class="text-[#6320ee] text-[10px] font-bold uppercase tracking-[0.1em]">Doctor Portal</p>
        </div>
    </div>
    
    <nav class="flex-1 px-4 space-y-1.5 overflow-y-auto">
        @foreach($menu as $menuItem)
            @if(!($menuItem['is_footer'] ?? false))
                <x-sidebar.doctor.item :item="$menuItem" :active="$isActive($menuItem)" />
            @endif
        @endforeach
    </nav>

    @php
        $footerItems = array_filter($menu, fn($i) => $i['is_footer'] ?? false);
    @endphp

    @if(count($footerItems) > 0)
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            @foreach($footerItems as $menuItem)
                <x-sidebar.doctor.item :item="$menuItem" :active="$isActive($menuItem)" />
            @endforeach
            
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-3 py-2.5 rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600 transition-all duration-200 group">
                    <span class="material-symbols-outlined text-xl group-hover:rotate-12 transition-transform">logout</span>
                    <span class="text-sm font-semibold">Sign Out</span>
                </button>
            </form>
        </div>
    @endif
</aside>
