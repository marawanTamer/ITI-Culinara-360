@extends('layouts.admin')

@section('title', 'Super Admin Dashboard')

@push('styles')
<style>
    .shadow-level-2:hover { box-shadow: 0px 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .shadow-level-3 { box-shadow: 0px 20px 25px -5px rgba(0, 0, 0, 0.1); }
    .ai-glow { box-shadow: 0px 0px 8px rgba(20, 184, 166, 0.3); }
    .ai-text { color: #14B8A6; }
    .ai-bg { background-color: rgba(20, 184, 166, 0.1); }
    .ai-border { border-color: #14B8A6; }
    
    .accent-orange-bg { background-color: rgba(249, 115, 22, 0.1); }
    .accent-orange-text { color: #F97316; }
    .accent-orange-border { border-left-color: #F97316; border-left-width: 4px; }
    
    .accent-teal-border { border-left-color: #14B8A6; border-left-width: 4px; }

    .chart-actual { background-color: #14B8A6; }
    .chart-projected { background-color: #9CA3AF; }
    .chart-ai-forecast { background: linear-gradient(to top, rgba(20, 184, 166, 0.2), transparent); border-top: 2px dashed #14B8A6; }
</style>
@endpush

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Global Overview</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Real-time metrics across all active branches.</p>
    </div>
    <div class="hidden md:flex gap-3">
        <a href="{{ route('admin.reports.index') }}" class="bg-white border border-outline text-on-surface font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-surface-container transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">download</span> Export Report
        </a>
    </div>
</div>

<!-- Key Metrics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
    <!-- Revenue Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-stack-md shadow-level-2 transition-shadow cursor-default group relative overflow-hidden">
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-50 to-transparent rounded-bl-full -mr-8 -mt-8 z-0 opacity-50 group-hover:scale-110 transition-transform"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-2">
                <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total Revenue</span>
                <span class="material-symbols-outlined text-green-600 bg-green-50 p-1 rounded-md">payments</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-headline-xl font-headline-xl text-primary">{{ \App\Models\Setting::formatPrice($totalRevenue) }}</span>
                <span class="text-label-md font-label-md text-green-700 bg-green-100 px-2 py-0.5 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">arrow_upward</span> 12%
                </span>
            </div>
            <p class="text-body-md font-body-md text-on-surface-variant mt-2">vs. last month</p>
        </div>
    </div>

    <!-- Orders Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-stack-md shadow-level-2 transition-shadow cursor-default">
        <div class="flex justify-between items-start mb-2">
            <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total Orders</span>
            <span class="material-symbols-outlined text-blue-600 bg-blue-50 p-1 rounded-md">receipt_long</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-headline-xl font-headline-xl text-primary">{{ $ordersCount }}</span>
        </div>
        <p class="text-body-md font-body-md text-on-surface-variant mt-2">Completed today</p>
    </div>

    <!-- Active Branches Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-stack-md shadow-level-2 transition-shadow cursor-default">
        <div class="flex justify-between items-start mb-2">
            <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Active Branches</span>
            <span class="material-symbols-outlined text-purple-600 bg-purple-50 p-1 rounded-md">storefront</span>
        </div>
        <div class="flex items-baseline gap-2">
            <span class="text-headline-xl font-headline-xl text-primary">{{ $branchesCount }}</span>
        </div>
        <p class="text-body-md font-body-md text-on-surface-variant mt-2">Operating globally</p>
    </div>

    <!-- Alerts Card -->
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-stack-md shadow-level-2 transition-shadow cursor-default relative overflow-hidden group">
        <div class="absolute left-0 top-0 h-full w-1 bg-orange-500"></div>
        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-orange-50 to-transparent rounded-bl-full -mr-8 -mt-8 z-0 opacity-50 group-hover:scale-110 transition-transform"></div>
        <div class="relative z-10 pl-2">
            <div class="flex justify-between items-start mb-2">
                <span class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Low Stock Alerts</span>
                <span class="material-symbols-outlined text-orange-600 bg-orange-50 p-1 rounded-md animate-pulse">warning</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-headline-xl font-headline-xl text-primary">{{ $usersCount }}</span>
            </div>
            <p class="text-body-md font-body-md text-orange-700 mt-2 font-medium">Require immediate action</p>
        </div>
    </div>
</div>

<!-- Main Content Bento Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    
    <!-- Real Charts Section (Spans 2 cols) -->
    <div class="lg:col-span-2 flex flex-col gap-gutter">
        
        <!-- AI Sales Forecast Chart -->
        @if(isset($forecastDates) && count($forecastDates) > 0)
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border ai-border flex flex-col p-6 relative overflow-hidden ai-glow">
            <div class="absolute top-0 right-0 p-3 opacity-20">
                <span class="material-symbols-outlined text-6xl text-teal-500">smart_toy</span>
            </div>
            <h3 class="text-headline-sm font-headline-sm ai-text mb-1 flex items-center gap-2">
                <span class="material-symbols-outlined">analytics</span> AI Sales Forecast (7 Days)
            </h3>
            <p class="text-sm text-on-surface-variant mb-4">Projected revenue based on historical data using linear regression.</p>
            <canvas id="forecastChart" height="120"></canvas>
        </div>
        @endif

        <!-- Sales Over Time Chart -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col p-6 relative overflow-hidden">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-teal-600">trending_up</span> Sales Over Time
            </h3>
            <canvas id="salesChart" height="120"></canvas>
        </div>

        <!-- Orders by Branch Chart -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col p-6 relative overflow-hidden">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-indigo-600">storefront</span> Orders by Branch
            </h3>
            <canvas id="branchChart" height="120"></canvas>
        </div>

        <!-- Expenses by Branch Chart -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col p-6 relative overflow-hidden">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-red-600">receipt_long</span> Expenses by Branch
            </h3>
            <canvas id="expensesChart" height="120"></canvas>
        </div>

        <!-- Top Selling Items Chart -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col p-6 relative overflow-hidden">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-orange-600">star</span> Top Selling Items
            </h3>
            <div class="h-[250px] flex justify-center">
                <canvas id="topItemsChart"></canvas>
            </div>
        </div>

        <!-- Chart.js Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                
                @if(isset($forecastDates) && count($forecastDates) > 0)
                const forecastCtx = document.getElementById('forecastChart').getContext('2d');
                new Chart(forecastCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_merge($salesOverTime->keys()->toArray(), $forecastDates)) !!},
                        datasets: [
                            {
                                label: 'Historical Revenue',
                                data: {!! json_encode(array_merge($salesOverTime->values()->toArray(), array_fill(0, count($forecastDates), null))) !!},
                                borderColor: '#9CA3AF',
                                backgroundColor: 'rgba(156, 163, 175, 0.1)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true,
                                pointRadius: 2
                            },
                            {
                                label: 'AI Forecast',
                                data: {!! json_encode(array_merge(array_fill(0, count($salesOverTime), null), $forecastSales)) !!},
                                borderColor: '#14B8A6',
                                backgroundColor: 'rgba(20, 184, 166, 0.2)',
                                borderWidth: 3,
                                borderDash: [5, 5],
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#14B8A6',
                                pointRadius: 4
                            }
                        ]
                    },
                    options: { 
                        responsive: true,
                        plugins: { legend: { position: 'top' } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
                @endif

                const salesCtx = document.getElementById('salesChart').getContext('2d');
                new Chart(salesCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($salesOverTime->keys()) !!},
                        datasets: [{
                            label: 'Revenue',
                            data: {!! json_encode($salesOverTime->values()) !!},
                            borderColor: '#0d9488',
                            backgroundColor: 'rgba(13, 148, 136, 0.1)',
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#0d9488',
                            pointRadius: 4
                        }]
                    },
                    options: { 
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });

                const branchCtx = document.getElementById('branchChart').getContext('2d');
                new Chart(branchCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($ordersByBranch->keys()) !!},
                        datasets: [{
                            label: 'Total Orders',
                            data: {!! json_encode($ordersByBranch->values()) !!},
                            backgroundColor: '#6366f1',
                            borderRadius: 6
                        }]
                    },
                    options: { 
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });

                const expensesCtx = document.getElementById('expensesChart').getContext('2d');
                new Chart(expensesCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($expensesByBranch->keys()) !!},
                        datasets: [{
                            label: 'Expenses',
                            data: {!! json_encode($expensesByBranch->values()) !!},
                            backgroundColor: '#ef4444',
                            borderRadius: 6
                        }]
                    },
                    options: { 
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });

                const topItemsCtx = document.getElementById('topItemsChart').getContext('2d');
                new Chart(topItemsCtx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($topSellingItems->keys()) !!},
                        datasets: [{
                            data: {!! json_encode($topSellingItems->values()) !!},
                            backgroundColor: ['#f97316', '#8b5cf6', '#06b6d4', '#eab308', '#10b981'],
                            borderWidth: 0
                        }]
                    },
                    options: { 
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { position: 'right' } 
                        }
                    }
                });
            });
        </script>
    </div>

    <!-- Right Column Stack -->
    <div class="flex flex-col gap-gutter h-full">
        <!-- Top Performing Branches -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex-1 flex flex-col">
            <div class="p-stack-md border-b border-surface-container flex justify-between items-center">
                <h3 class="text-headline-md font-headline-md text-primary">Top Performers</h3>
                <a href="{{ route('admin.branches.index') }}" class="text-label-md font-label-md text-primary hover:bg-surface-container px-2 py-1 rounded transition-colors">View All</a>
            </div>
            
            <div class="p-stack-sm flex-1 flex flex-col gap-1">
                @forelse($topBranches ?? [] as $branch)
                <!-- Branch Item -->
                <div class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition-colors group cursor-pointer border-l-4 border-transparent hover:accent-teal-border">
                    <div>
                        <h4 class="text-data-mono font-data-mono text-primary group-hover:text-teal-700 transition-colors">{{ $branch->name }}</h4>
                        <p class="text-label-md font-label-md text-on-surface-variant">{{ $branch->location }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-data-mono font-data-mono text-primary">{{ \App\Models\Setting::getCurrencySymbol() }}{{ number_format($branch->orders_sum_total_amount ?? 0, 1) }}k</p>
                    </div>
                </div>
                @empty
                <div class="p-4 text-center text-on-surface-variant">No top branches data available.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex-1 flex flex-col">
            <div class="p-stack-md border-b border-surface-container flex justify-between items-center">
                <h3 class="text-headline-md font-headline-md text-primary">Recent Activity</h3>
            </div>
            
            <div class="p-stack-md flex-1 overflow-hidden relative">
                <!-- Fade Out Bottom -->
                <div class="absolute bottom-0 left-0 w-full h-8 bg-gradient-to-t from-white to-transparent z-10 pointer-events-none"></div>
                
                <div class="space-y-4 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-surface-variant before:to-transparent">
                    
                    <!-- Activity Item -->
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-blue-100 text-blue-600 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                            <span class="material-symbols-outlined text-[20px]">person_add</span>
                        </div>
                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-3 rounded border border-surface-container shadow-sm group-hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-label-md font-label-md text-primary">Staffing</span>
                                <span class="text-label-md font-label-md text-on-surface-variant">2m ago</span>
                            </div>
                            <p class="text-body-md font-body-md text-on-surface-variant">New manager assigned to <span class="font-medium text-primary">Cairo Branch</span></p>
                        </div>
                    </div>
                    
                    <!-- Activity Item -->
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mt-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-green-100 text-green-600 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        </div>
                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-3 rounded border border-surface-container shadow-sm group-hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-label-md font-label-md text-primary">Inventory</span>
                                <span class="text-label-md font-label-md text-on-surface-variant">1h ago</span>
                            </div>
                            <p class="text-body-md font-body-md text-on-surface-variant">Stock transfer approved for <span class="font-medium text-primary">Westside</span></p>
                        </div>
                    </div>
                    
                    <!-- Activity Item (Alert) -->
                    <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mt-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-orange-100 text-orange-600 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                            <span class="material-symbols-outlined text-[20px]">warning</span>
                        </div>
                        <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-orange-50 p-3 rounded border border-orange-200 shadow-sm group-hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-label-md font-label-md text-orange-800">Alert</span>
                                <span class="text-label-md font-label-md text-orange-600/70">3h ago</span>
                            </div>
                            <p class="text-body-md font-body-md text-orange-900">Critical low stock: Olive Oil at <span class="font-medium">Downtown</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Prominent AI Assistant FAB -->
<a href="{{ route('admin.ai-assistant') }}" class="fixed bottom-8 right-8 z-50 flex items-center gap-3 bg-white border border-teal-500 rounded-full p-4 pr-6 shadow-level-3 ai-glow hover:scale-105 transition-transform group">
    <div class="relative">
        <span class="material-symbols-outlined ai-text text-3xl">smart_toy</span>
        <span class="absolute top-0 right-0 w-3 h-3 bg-teal-500 border-2 border-white rounded-full animate-ping"></span>
        <span class="absolute top-0 right-0 w-3 h-3 bg-teal-500 border-2 border-white rounded-full"></span>
    </div>
    <div class="flex flex-col items-start">
        <span class="text-label-md font-label-md text-on-surface-variant">Need Insights?</span>
        <span class="text-data-mono font-data-mono text-primary font-bold group-hover:text-teal-700 transition-colors">Ask AI Assistant</span>
    </div>
</a>
@endsection
