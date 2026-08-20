<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Burger Factory') - Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    @include('layouts.partials.admin-tailwind-config')
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F3F4F6; }
        .shadow-level-1 { box-shadow: 0px 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .shadow-level-2:hover { box-shadow: 0px 10px 15px -3px rgba(0, 0, 0, 0.1); }
        .ai-glow { box-shadow: 0px 0px 8px rgba(20, 184, 166, 0.3); }
        .ai-text { color: #14B8A6; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-background min-h-screen flex flex-col md:flex-row" x-data="{ mobileNav: false, searchOpen: false, searchQuery: '', searchResults: [] }">
    @include('layouts.partials.admin-mobile-header')
    @if(auth()->user()->role === 'super_admin')
        @include('layouts.partials.admin-sidebar')
    @elseif(auth()->user()->role === 'branch_manager')
        @include('layouts.partials.manager-sidebar')
    @endif

    <main class="flex-1 w-full md:ml-64 pt-20 md:pt-8 px-container-padding-mobile md:px-container-padding-desktop pb-24 md:pb-12 max-w-[1400px] mx-auto">
        @include('layouts.partials.flash-messages')
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
