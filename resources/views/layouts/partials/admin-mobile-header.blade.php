<!-- TopNavBar (Mobile Only) -->
<header class="md:hidden fixed top-0 left-0 w-full z-50 flex justify-between items-center px-6 h-16 bg-surface border-b border-outline-variant shadow-sm transition-all duration-200">
    <div class="flex items-center gap-3">
        <button @click="mobileNav = !mobileNav" class="material-symbols-outlined text-on-surface">menu</button>
        <span class="text-headline-md font-headline-md font-bold text-tertiary">Burger Factory</span>
    </div>
    <div class="flex items-center gap-4">
        <span class="material-symbols-outlined text-primary cursor-pointer hover:bg-surface-container rounded-full p-2 transition-colors">notifications</span>
        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-sm">
            {{ substr(Auth::user()->name ?? 'AD', 0, 2) }}
        </div>
    </div>
</header>
