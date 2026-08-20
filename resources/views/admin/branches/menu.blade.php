@extends('layouts.admin')

@section('title', 'Manage Branch Menu')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Manage Menu - {{ $branch->name }}</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Customize availability and prices for this branch.</p>
    </div>
    <div>
        <a href="{{ route('admin.branches.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Branches
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-4xl">
    <form method="POST" action="{{ route('admin.branches.menu.update', $branch) }}">
        @csrf
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant">
                        <th class="py-3 px-4 font-semibold text-sm text-on-surface">Item</th>
                        <th class="py-3 px-4 font-semibold text-sm text-on-surface text-center">Available</th>
                        <th class="py-3 px-4 font-semibold text-sm text-on-surface">Base Price</th>
                        <th class="py-3 px-4 font-semibold text-sm text-on-surface">Branch Price (Override)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menuItems as $item)
                        @php
                            $pivot = $branchMenuItems->get($item->id)->pivot ?? null;
                            $isAvailable = $pivot ? $pivot->is_available : true;
                            $priceOverride = $pivot ? $pivot->price_override : '';
                        @endphp
                        <tr class="border-b border-outline-variant hover:bg-surface-container-low transition-colors">
                            <td class="py-3 px-4">
                                <div class="font-medium text-on-surface">{{ $item->name }}</div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="checkbox" name="items[{{ $item->id }}][is_available]" value="1" {{ $isAvailable ? 'checked' : '' }} class="rounded border-outline-variant text-teal-600 focus:ring-teal-500 w-5 h-5">
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant">{{ \App\Models\Setting::formatPrice($item->price) }}</td>
                            <td class="py-3 px-4">
                                <input type="number" step="0.01" min="0" name="items[{{ $item->id }}][price_override]" value="{{ $priceOverride }}" placeholder="Leave blank to use base" class="w-full px-3 py-1 border border-outline-variant rounded bg-surface-container-lowest text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Save Branch Menu</button>
        </div>
    </form>
</div>
@endsection
