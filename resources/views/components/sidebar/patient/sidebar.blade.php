@props(['item', 'active'])

<nav class="h-20 border-t flex items-center justify-around px-6 bg-white shrink-0">
    @foreach($menu as $menuItem)
        <x-sidebar.patient.item :item="$menuItem" :active="$isActive($menuItem)" />
    @endforeach
</nav>
