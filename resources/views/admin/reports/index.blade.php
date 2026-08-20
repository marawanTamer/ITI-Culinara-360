@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Sales & Analytics</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Detailed performance metrics across branches.</p>
    </div>
    <div class="flex gap-3">
        <form method="GET" action="{{ route('admin.reports.export') }}">
            <input type="hidden" name="branch_id" value="{{ $branchId }}">
            <input type="hidden" name="date_range" value="{{ $dateRange }}">
            <button type="submit" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span> Export Report (CSV)
            </button>
        </form>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-4 mb-stack-lg">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1">Branch</label>
            <select name="branch_id" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 min-w-[200px]">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1">Date Range</label>
            <select name="date_range" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 min-w-[150px]">
                <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                <option value="yesterday" {{ $dateRange == 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>This Week</option>
                <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="this_year" {{ $dateRange == 'this_year' ? 'selected' : '' }}>This Year</option>
            </select>
        </div>
        <div>
            <button type="submit" class="bg-surface-container-high text-on-surface-variant py-2 px-6 rounded-lg hover:bg-surface-container-highest transition-colors font-medium h-[42px]">Apply Filters</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
    <!-- Stat 1 -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center">
                <span class="material-symbols-outlined">payments</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Gross Revenue</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ \App\Models\Setting::formatPrice($totalRevenue) }}</p>
    </div>
    
    <!-- Stat 2 -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center">
                <span class="material-symbols-outlined">receipt_long</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Total Orders</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ number_format($totalOrders) }}</p>
    </div>

    <!-- Stat 3 -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center">
                <span class="material-symbols-outlined">trending_down</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Expenses</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ \App\Models\Setting::formatPrice($totalExpenses) }}</p>
    </div>

    <!-- Stat 4 -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center">
                <span class="material-symbols-outlined">account_balance_wallet</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Net Revenue</h3>
        </div>
        <p class="text-display-sm font-display-sm {{ $netRevenue >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ \App\Models\Setting::formatPrice($netRevenue) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter">
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
        <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Top Selling Items</h3>
        <div class="space-y-4">
            @forelse($bestSellingItems as $item)
                <div class="flex justify-between items-center">
                    <div>
                        <div class="font-medium text-primary">{{ $item->product_name_snapshot }}</div>
                        <div class="text-label-md text-on-surface-variant">{{ $item->total_quantity }} sold</div>
                    </div>
                    <div class="font-bold text-green-600">{{ \App\Models\Setting::formatPrice($item->total_revenue) }}</div>
                </div>
            @empty
                <div class="text-center text-on-surface-variant py-4">No sales data for this period.</div>
            @endforelse
        </div>
    </div>
    
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
        <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Key Insights</h3>
        <ul class="space-y-4">
            <li class="flex items-start gap-3">
                <span class="material-symbols-outlined text-teal-600 mt-0.5">insights</span>
                <div>
                    <div class="font-medium text-primary">Average Order Value</div>
                    <div class="text-body-md text-on-surface-variant">Customers spend an average of <strong class="text-primary">{{ \App\Models\Setting::formatPrice($averageOrderValue) }}</strong> per order during this period.</div>
                </div>
            </li>
        </ul>
    </div>
</div>

@endsection
