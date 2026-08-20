<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order #') }}{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col md:flex-row gap-8">
                
                <!-- Order Details -->
                <div class="flex-1">
                    <h3 class="text-lg font-bold mb-4">Order Details</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                        <div>
                            <p class="text-gray-500">Date</p>
                            <p class="font-semibold">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Branch</p>
                            <p class="font-semibold">{{ optional($order->branch)->name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Type</p>
                            <p class="font-semibold capitalize">{{ $order->type }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Cashier</p>
                            <p class="font-semibold">{{ optional($order->user)->name }}</p>
                        </div>
                        @if($order->table_number)
                        <div>
                            <p class="text-gray-500">Table Number</p>
                            <p class="font-semibold">{{ $order->table_number }}</p>
                        </div>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold mb-4">Items</h3>
                    <div class="border rounded-md divide-y">
                        @foreach($order->orderItems as $item)
                        <div class="p-4 flex justify-between items-center">
                            <div class="flex gap-4 items-center">
                                @if(optional($item->menuItem)->image)
                                    <img src="{{ $item->menuItem->image }}" alt="{{ $item->menuItem->name }}" class="w-12 h-12 object-cover rounded-md">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded-md"></div>
                                @endif
                                <div>
                                    <p class="font-bold text-gray-800">{{ optional($item->menuItem)->name ?? 'Unknown Item' }}</p>
                                    <p class="text-sm text-gray-500">{{ \App\Models\Setting::formatPrice($item->price) }} x {{ $item->quantity }}</p>
                                    @if($item->notes)
                                        <p class="text-xs text-gray-400 italic">Notes: {{ $item->notes }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="font-bold text-gray-900">
                                {{ \App\Models\Setting::formatPrice($item->price * $item->quantity) }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6 flex flex-col items-end border-t pt-4 text-sm gap-2 text-gray-700">
                        <div class="flex justify-between w-48">
                            <span>Subtotal:</span>
                            <span class="font-semibold">{{ \App\Models\Setting::formatPrice($order->subtotal ?? ($order->total_amount / 1.14)) }}</span>
                        </div>
                        <div class="flex justify-between w-48">
                            <span>Tax (14%):</span>
                            <span class="font-semibold">{{ \App\Models\Setting::formatPrice($order->tax ?? ($order->total_amount - ($order->total_amount / 1.14))) }}</span>
                        </div>
                        <div class="flex justify-between w-48 text-lg font-bold text-gray-900 mt-2">
                            <span>Total:</span>
                            <span>{{ \App\Models\Setting::formatPrice($order->total_amount) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions / Status -->
                <div class="w-full md:w-1/3 border-t md:border-t-0 md:border-l pt-6 md:pt-0 md:pl-6 text-sm">
                    <h3 class="text-lg font-bold mb-4">Manage Order</h3>

                    <div class="mb-6">
                        <p class="text-gray-500 mb-2">Current Status</p>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            @if($order->status == 'completed') bg-green-100 text-green-800 
                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800 
                            @elseif($order->status == 'preparing') bg-blue-100 text-blue-800 
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('orders.status.update', $order) }}" class="mb-6">
                        @csrf
                        @method('PATCH')
                        <p class="text-gray-500 mb-2">Update Status</p>
                        <div class="flex gap-2">
                            <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                            </select>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                Save
                            </button>
                        </div>
                    </form>

                    <button class="w-full mt-4 px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300" onclick="window.print()">
                        Print Receipt
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
