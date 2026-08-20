@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Order #{{ $order->id }}</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">{{ $order->created_at->format('M d, Y h:i A') }}</p>
    </div>
    <div>
        <a href="{{ route('manager.orders.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Orders
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
    <!-- Order Details -->
    <div class="col-span-1 md:col-span-2 space-y-gutter">
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
            <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Items</h3>
            <ul class="divide-y divide-surface-container">
                @foreach($order->orderItems as $item)
                    <li class="py-3 flex justify-between items-center">
                        <div>
                            <div class="font-medium text-primary">{{ $item->product_name_snapshot }}</div>
                            <div class="text-label-md text-on-surface-variant">{{ \App\Models\Setting::formatPrice($item->price) }} x {{ $item->quantity }}</div>
                        </div>
                        <div class="font-bold text-primary">{{ \App\Models\Setting::formatPrice($item->price * $item->quantity) }}</div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Summary & Status -->
    <div class="col-span-1 space-y-gutter">
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
            <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Summary</h3>
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-body-md text-on-surface-variant">
                    <span>Subtotal</span>
                    <span>{{ \App\Models\Setting::formatPrice($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between text-body-md text-on-surface-variant">
                    <span>Tax</span>
                    <span>{{ \App\Models\Setting::formatPrice($order->tax) }}</span>
                </div>
                <div class="flex justify-between font-bold text-primary pt-2 border-t border-surface-container">
                    <span>Total</span>
                    <span>{{ \App\Models\Setting::formatPrice($order->total_amount) }}</span>
                </div>
            </div>
            
            <div class="pt-4 border-t border-surface-container">
                <p class="text-label-md font-label-md text-on-surface-variant mb-1">Order Type</p>
                <p class="uppercase font-medium text-primary">{{ $order->type }}</p>
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
            <h3 class="text-headline-md font-headline-md text-primary mb-4 border-b border-surface-container pb-2">Update Status</h3>
            <form action="{{ route('manager.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <select name="status" class="w-full px-3 py-2 mb-4 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                    <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Ready</option>
                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="canceled" {{ $order->status === 'canceled' ? 'selected' : '' }}>Canceled</option>
                </select>
                <button type="submit" class="w-full bg-primary text-on-primary py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Update Order</button>
            </form>
        </div>
    </div>
</div>
@endsection
