@extends('layouts.admin')

@section('title', 'Menu Management')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Menu Items</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Manage food and drinks.</p>
    </div>
    <div class="flex gap-3">
        <!-- We could also have a categories management page, but for now just one action -->
        <a href="{{ route('admin.menu.create') }}" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span> Add Menu Item
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden mb-stack-lg">
    <div class="p-4 border-b border-surface-container flex flex-col sm:flex-row justify-between items-center gap-4">
        <form method="GET" action="{{ route('admin.menu.index') }}" class="flex gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-2 text-on-surface-variant">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search menu..." class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-shadow">
            </div>
            <select name="category_id" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-100 text-blue-700 font-semibold py-2 px-4 rounded-lg hover:bg-blue-200 transition-colors">Filter</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-gutter">
    @forelse($menuItems as $item)
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant overflow-hidden flex flex-col group hover:shadow-level-2 transition-shadow">
        <div class="h-40 bg-surface-container relative">
            @if($item->image)
                <img src="{{ str_starts_with($item->image, 'http') ? $item->image : Storage::url($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-on-surface-variant bg-gray-200">
                    <span class="material-symbols-outlined text-4xl">restaurant</span>
                </div>
            @endif
            @if(!$item->is_available)
                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                    <span class="text-white font-bold px-3 py-1 bg-red-600 rounded-full text-xs">Out of Stock</span>
                </div>
            @endif
        </div>
        <div class="p-4 flex-1 flex flex-col">
            <div class="flex justify-between items-start mb-1">
                <h3 class="text-headline-md font-headline-md text-primary line-clamp-1">{{ $item->name }}</h3>
                <span class="text-data-mono font-bold text-green-600">{{ \App\Models\Setting::formatPrice($item->price) }}</span>
            </div>
            <p class="text-label-md text-on-surface-variant mb-2">{{ $item->category->name }}</p>
            <p class="text-body-md text-on-surface-variant line-clamp-2 flex-1">{{ $item->description }}</p>
            
            <div class="mt-4 pt-3 border-t border-surface-container flex justify-between">
                <a href="{{ route('admin.menu.edit', $item) }}" class="text-on-surface-variant hover:text-blue-600 transition-colors flex items-center gap-1 text-label-md">
                    <span class="material-symbols-outlined text-[16px]">edit</span> Edit
                </a>
                <form action="{{ route('admin.menu.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-on-surface-variant hover:text-red-600 transition-colors flex items-center gap-1 text-label-md">
                        <span class="material-symbols-outlined text-[16px]">delete</span> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full p-8 text-center text-on-surface-variant bg-surface-container-lowest rounded-xl border border-outline-variant">
        No menu items found.
    </div>
    @endforelse
</div>

<div class="mt-stack-lg">
    {{ $menuItems->links() }}
</div>
@endsection
