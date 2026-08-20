@extends('layouts.admin')

@section('title', 'Add Inventory Stock')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Add Inventory Stock</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Assign raw materials to a branch.</p>
    </div>
    <div>
        <a href="{{ route('admin.inventory.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Inventory
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.inventory.store') }}">
        @csrf
        
        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="branch_id">Branch *</label>
            <select name="branch_id" id="branch_id" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">-- Select Branch --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            @error('branch_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="inventory_item_id">Material / Item *</label>
            <select name="inventory_item_id" id="inventory_item_id" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">-- Select Material --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ old('inventory_item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->unit }})</option>
                @endforeach
            </select>
            @error('inventory_item_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="quantity">Initial Quantity *</label>
                <input type="number" step="0.01" min="0" name="quantity" id="quantity" value="{{ old('quantity', 0) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('quantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="low_stock_threshold">Low Stock Alert Threshold *</label>
                <input type="number" step="0.01" min="0" name="low_stock_threshold" id="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('low_stock_threshold') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.inventory.index') }}" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors font-medium">Cancel</a>
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Add Stock</button>
        </div>
    </form>
</div>
@endsection
