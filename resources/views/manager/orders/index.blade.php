@extends('layouts.admin')

@section('title', 'Branch Orders')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Orders</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Manage orders for your branch.</p>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="p-4 border-b border-surface-container flex flex-col sm:flex-row justify-between items-center gap-4">
        <form method="GET" action="{{ route('manager.orders.index') }}" class="flex flex-wrap gap-2 w-full">
            <select name="status" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 min-w-[200px]">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>
            
            <button type="submit" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">Order ID</th>
                    <th class="p-4 font-semibold">Date & Time</th>
                    <th class="p-4 font-semibold">Type</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 font-semibold text-right">Total</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($orders as $order)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4 font-medium">#{{ $order->id }}</td>
                    <td class="p-4 text-on-surface-variant">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                    <td class="p-4 uppercase text-sm">{{ $order->type }}</td>
                    <td class="p-4">
                        @if($order->status === 'completed')
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Completed</span>
                        @elseif($order->status === 'pending')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Pending</span>
                        @elseif($order->status === 'canceled')
                            <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Canceled</span>
                        @else
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">{{ ucfirst($order->status) }}</span>
                        @endif
                    </td>
                    <td class="p-4 text-right font-bold text-primary">{{ \App\Models\Setting::formatPrice($order->total_amount) }}</td>
                    <td class="p-4 text-right">
                        <a href="{{ route('manager.orders.show', $order) }}" class="p-1 text-on-surface-variant hover:text-teal-600 transition-colors inline-block" title="View Order">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-on-surface-variant">
                        No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-container">
        {{ $orders->links() }}
    </div>
</div>
@endsection
