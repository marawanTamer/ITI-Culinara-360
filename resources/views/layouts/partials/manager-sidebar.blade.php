@php
$navItems = [
    ['route' => 'manager.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
    ['route' => 'manager.inventory.index', 'icon' => 'inventory_2', 'label' => 'Inventory'],
    ['route' => 'manager.orders.index', 'icon' => 'receipt_long', 'label' => 'Orders'],
];
@endphp

<nav class="hidden md:flex fixed left-0 top-0 h-full flex-col pt-16 pb-8 z-40 bg-surface border-r border-outline-variant shadow-md w-64">
    <div class="px-6 pb-6 border-b border-outline-variant flex flex-col items-center">
        <div class="w-16 h-16 rounded-xl mb-3 bg-blue-100 text-blue-700 flex items-center justify-center">
            <span class="material-symbols-outlined text-3xl">store</span>
        </div>
        <h2 class="text-headline-md font-headline-md text-tertiary text-center">Branch Manager</h2>
        <p class="text-body-md text-on-surface-variant">{{ auth()->user()->branch->name ?? 'Unknown Branch' }}</p>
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
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 text-on-surface-variant px-4 py-2 hover:bg-surface-container-high rounded-lg transition-all">
                <span class="material-symbols-outlined">logout</span>
                <span class="text-body-md">Logout</span>
            </button>
        </form>
    </div>
</nav>
