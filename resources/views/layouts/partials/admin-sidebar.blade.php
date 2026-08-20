@php
$navItems = [
    ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
    ['route' => 'admin.branches.index', 'icon' => 'store', 'label' => 'Branches'],
    ['route' => 'admin.menu.index', 'icon' => 'restaurant_menu', 'label' => 'Menu'],
    ['route' => 'admin.inventory.index', 'icon' => 'inventory_2', 'label' => 'Inventory'],
    ['route' => 'admin.expenses.index', 'icon' => 'receipt_long', 'label' => 'Expenses'],
    ['route' => 'admin.users.index', 'icon' => 'badge', 'label' => 'Staff'],
    ['route' => 'admin.registrations.index', 'icon' => 'how_to_reg', 'label' => 'Registrations'],
    ['route' => 'admin.reports.index', 'icon' => 'analytics', 'label' => 'Reports'],
    ['route' => 'admin.ai-assistant', 'icon' => 'smart_toy', 'label' => 'AI Assistant'],
];
$bottomNav = [
    ['route' => 'admin.settings.index', 'icon' => 'settings', 'label' => 'Settings'],
    ['route' => 'admin.support.index', 'icon' => 'help', 'label' => 'Support'],
];
@endphp

<nav class="hidden md:flex fixed left-0 top-0 h-full flex-col pt-16 pb-8 z-40 bg-surface border-r border-outline-variant shadow-md w-64">
    <div class="px-6 pb-6 border-b border-outline-variant flex flex-col items-center">
        <div class="w-16 h-16 rounded-xl mb-3 bg-secondary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">restaurant</span>
        </div>
        <h2 class="text-headline-md font-headline-md text-tertiary text-center">Global Admin</h2>
        <p class="text-body-md text-on-surface-variant">All Branches</p>
    </div>
    <div class="flex-1 overflow-y-auto py-4 px-2 space-y-1">
        @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg transition-all {{ request()->routeIs(str_replace('.index', '.*', $item['route']).'*') || request()->routeIs($item['route']) ? 'bg-secondary-container text-on-secondary-container border-l-4 border-tertiary font-bold' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
                <span class="text-body-md">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
    <div class="px-2 pt-4 border-t border-outline-variant space-y-1">
        @foreach($bottomNav as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 text-on-surface-variant px-4 py-2 hover:bg-surface-container-high rounded-lg transition-all {{ request()->routeIs($item['route'].'*') ? 'bg-surface-container-high font-bold' : '' }}">
                <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
                <span class="text-body-md">{{ $item['label'] }}</span>
            </a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 text-on-surface-variant px-4 py-2 hover:bg-surface-container-high rounded-lg transition-all">
                <span class="material-symbols-outlined">logout</span>
                <span class="text-body-md">Logout</span>
            </button>
        </form>
    </div>
</nav>
