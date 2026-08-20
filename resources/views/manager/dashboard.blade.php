@extends('layouts.admin')

@section('title', 'Branch Dashboard')

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-tertiary mb-2">{{ auth()->user()->branch->name ?? 'Branch' }} Dashboard</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant">Daily overview and real-time operations.</p>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center">
                <span class="material-symbols-outlined">receipt_long</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Today's Orders</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ $todayOrders }}</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center">
                <span class="material-symbols-outlined">payments</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Today's Revenue</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ \App\Models\Setting::formatPrice($todayRevenue) }}</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-700 flex items-center justify-center">
                <span class="material-symbols-outlined">pending_actions</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Pending Orders</h3>
        </div>
        <p class="text-display-sm font-display-sm text-primary">{{ $pendingOrders }}</p>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-5">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-10 h-10 rounded-full bg-red-100 text-red-700 flex items-center justify-center">
                <span class="material-symbols-outlined">warning</span>
            </div>
            <h3 class="text-label-lg font-label-lg text-on-surface-variant">Low Stock Items</h3>
        </div>
        <p class="text-display-sm font-display-sm {{ count($lowStockItems) > 0 ? 'text-red-600' : 'text-primary' }}">{{ count($lowStockItems) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
    <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col h-full">
        <div class="p-4 border-b border-surface-container">
            <h3 class="text-headline-sm font-headline-sm text-primary">Recent Orders</h3>
        </div>
        <div class="p-0 overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                        <th class="p-4">Order ID</th>
                        <th class="p-4">Time</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container text-body-md text-primary">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="p-4 font-medium">#{{ $order->id }}</td>
                            <td class="p-4">{{ $order->created_at->diffForHumans() }}</td>
                            <td class="p-4 uppercase">{{ $order->type }}</td>
                            <td class="p-4">
                                @if($order->status === 'completed')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Completed</span>
                                @elseif($order->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Pending</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-right font-bold">{{ \App\Models\Setting::formatPrice($order->total_amount) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center">No recent orders.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col h-full">
        <div class="p-4 border-b border-surface-container">
            <h3 class="text-headline-sm font-headline-sm text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-red-500">warning</span> Action Needed
            </h3>
        </div>
        <div class="p-4 flex-1">
            @if(count($lowStockItems) > 0)
                <ul class="space-y-3">
                    @foreach($lowStockItems as $item)
                        <li class="flex justify-between items-center border-b border-surface-container pb-2">
                            <div>
                                <div class="font-medium text-primary">{{ $item->inventoryItem->name }}</div>
                                <div class="text-label-md text-on-surface-variant">Thresh: {{ $item->low_stock_threshold }}</div>
                            </div>
                            <div class="text-right">
                                <span class="font-bold text-red-600">{{ $item->quantity }}</span> {{ $item->inventoryItem->unit }}
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center text-on-surface-variant py-8">
                    <span class="material-symbols-outlined text-4xl mb-2 text-green-500">check_circle</span>
                    <p>All stock levels are adequate.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
