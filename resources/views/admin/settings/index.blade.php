@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">System Settings</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Configure global application preferences.</p>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.settings.store') }}">
        @csrf
        
        <h3 class="text-headline-sm font-headline-sm text-primary mb-4 border-b border-surface-container pb-2">General Info</h3>
        
        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="restaurant_name">Restaurant Name *</label>
            <input type="text" name="restaurant_name" id="restaurant_name" value="{{ old('restaurant_name', \App\Models\Setting::get('restaurant_name', 'My Restaurant')) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('restaurant_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <h3 class="text-headline-sm font-headline-sm text-primary mt-8 mb-4 border-b border-surface-container pb-2">Financial Settings</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="tax_rate">Global Tax Rate (%) *</label>
                <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="tax_rate" value="{{ old('tax_rate', \App\Models\Setting::get('tax_rate', '5.00')) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('tax_rate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="currency">Currency *</label>
                <select name="currency" id="currency" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <option value="USD" {{ \App\Models\Setting::get('currency') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                    <option value="EUR" {{ \App\Models\Setting::get('currency') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                    <option value="GBP" {{ \App\Models\Setting::get('currency') == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                    <option value="EGP" {{ \App\Models\Setting::get('currency') == 'EGP' ? 'selected' : '' }}>EGP (ج.م)</option>
                </select>
                @error('currency') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <h3 class="text-headline-sm font-headline-sm text-primary mt-8 mb-4 border-b border-surface-container pb-2">POS & Printing (New Features)</h3>
        <div class="mb-6">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="receipt_footer">Receipt Footer Message</label>
            <textarea name="receipt_footer" id="receipt_footer" rows="3" placeholder="e.g. Thank you for dining with us! Follow us on Instagram @MyRestaurant" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">{{ old('receipt_footer', \App\Models\Setting::get('receipt_footer')) }}</textarea>
            @error('receipt_footer') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            <p class="text-xs text-on-surface-variant mt-1">This message will be automatically printed at the bottom of customer receipts across all branches.</p>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Save Settings</button>
        </div>
    </form>
</div>
@endsection
