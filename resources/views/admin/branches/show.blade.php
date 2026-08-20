@extends('layouts.admin')

@section('title', 'Branch Details')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">{{ $branch->name }}</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Branch Overview & Performance</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.branches.index') }}" class="bg-white border border-outline text-on-surface font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-surface-container transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back
        </a>
        <a href="{{ route('admin.branches.edit', $branch) }}" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">edit</span> Edit Branch
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-stack-lg">
    <!-- Branch Info Card -->
    <div class="col-span-1 md:col-span-2 bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
        <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Information</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <p class="text-label-md font-label-md text-on-surface-variant">Location</p>
                <p class="text-body-md font-medium text-primary mt-1">{{ $branch->location }}</p>
            </div>
            <div>
                <p class="text-label-md font-label-md text-on-surface-variant">Phone</p>
                <p class="text-body-md font-medium text-primary mt-1">{{ $branch->phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-label-md font-label-md text-on-surface-variant">Manager</p>
                <p class="text-body-md font-medium text-primary mt-1 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">person</span> 
                    {{ $branch->manager->name ?? 'Unassigned' }}
                </p>
            </div>
            <div>
                <p class="text-label-md font-label-md text-on-surface-variant">Status</p>
                <div class="mt-1">
                    @if($branch->status === 'open')
                        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Active / Open</span>
                    @else
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Inactive / Closed</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Card -->
    <div class="col-span-1 bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
        <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Quick Stats</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-body-md text-on-surface-variant">Total Orders</span>
                <span class="text-data-mono font-bold text-primary">{{ number_format($branch->orders()->count()) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-body-md text-on-surface-variant">Total Revenue</span>
                <span class="text-data-mono font-bold text-green-600">{{ \App\Models\Setting::getCurrencySymbol() }}{{ number_format($branch->orders()->where('status', 'completed')->sum('total_amount'), 2) }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-body-md text-on-surface-variant">Total Expenses</span>
                <span class="text-data-mono font-bold text-red-600">{{ \App\Models\Setting::formatPrice($branch->expenses()->sum('amount')) }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-surface-container">
                <span class="text-body-md font-semibold text-primary">Est. Profit</span>
                @php
                    $profit = $branch->orders()->where('status', 'completed')->sum('total_amount') - $branch->expenses()->sum('amount');
                @endphp
                <span class="text-data-mono font-bold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ \App\Models\Setting::formatPrice($profit) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
