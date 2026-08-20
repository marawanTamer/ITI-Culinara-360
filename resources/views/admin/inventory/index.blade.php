@extends('layouts.admin')

@section('title', 'Inventory Management')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Inventory Management</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Track raw materials and stock levels across all branches.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.inventory.create') }}" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span> Add Stock
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="p-4 border-b border-surface-container flex flex-col sm:flex-row justify-between items-center gap-4">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex flex-wrap gap-2 w-full">
            <div class="relative flex-1 min-w-[200px]">
                <span class="material-symbols-outlined absolute left-3 top-2 text-on-surface-variant">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search materials..." class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-shadow">
            </div>
            
            <select name="branch_id" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            
            <div class="flex items-center gap-2 px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest">
                <input type="checkbox" name="alert" id="alert" value="low_stock" {{ request('alert') === 'low_stock' ? 'checked' : '' }} class="rounded border-outline-variant text-teal-600 focus:ring-teal-500">
                <label for="alert" class="text-body-md text-on-surface-variant">Low Stock Only</label>
            </div>
            
            <button type="submit" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">Material</th>
                    <th class="p-4 font-semibold">Branch</th>
                    <th class="p-4 font-semibold text-right">Current Stock</th>
                    <th class="p-4 font-semibold text-center">Unit</th>
                    <th class="p-4 font-semibold text-right">Min Threshold</th>
                    <th class="p-4 font-semibold text-center">Status</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($inventories as $inv)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4">
                        <div class="font-medium">{{ $inv->inventoryItem->name ?? 'Unknown Item' }}</div>
                        <div class="text-label-md text-on-surface-variant">{{ $inv->inventoryItem->description ?? '' }}</div>
                    </td>
                    <td class="p-4 text-on-surface-variant">{{ $inv->branch->name ?? 'Unknown Branch' }}</td>
                    <td class="p-4 text-right">
                        <span class="font-data-mono font-bold {{ $inv->isLowStock() ? 'text-red-600' : 'text-primary' }}">{{ number_format($inv->quantity, 2) }}</span>
                    </td>
                    <td class="p-4 text-center text-on-surface-variant">{{ $inv->inventoryItem->unit ?? 'Unit' }}</td>
                    <td class="p-4 text-right text-on-surface-variant">{{ number_format($inv->low_stock_threshold, 2) }}</td>
                    <td class="p-4 text-center">
                        @if($inv->isLowStock())
                            <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full flex items-center justify-center gap-1 w-max mx-auto">
                                <span class="material-symbols-outlined text-[14px]">warning</span> Low Stock
                            </span>
                        @else
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Good</span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <a href="{{ route('admin.inventory.edit', $inv) }}" class="p-1 text-on-surface-variant hover:text-blue-600 transition-colors inline-block" title="Edit Stock">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-on-surface-variant">
                        No inventory records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-container">
        {{ $inventories->links() }}
    </div>
</div>
@endsection
