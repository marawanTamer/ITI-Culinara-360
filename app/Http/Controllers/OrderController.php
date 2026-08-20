<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'branch'])->orderBy('created_at', 'desc');

        if ($request->filled('order_number')) {
            $query->where('id', $request->order_number);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date') && $request->date === 'today') {
            $query->whereDate('created_at', today());
        }

        $orders = $query->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['orderItems.menuItem', 'user', 'branch']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,completed,canceled'
        ]);

        $order->update(['status' => $request->status]);

        if ($request->status === 'canceled') {
            foreach ($order->orderItems as $item) {
                $inventoryItem = \App\Models\InventoryItem::where('name', $item->menuItem->name)->first();
                if ($inventoryItem) {
                    $branchInventory = \App\Models\BranchInventory::where('branch_id', $order->branch_id)
                        ->where('inventory_item_id', $inventoryItem->id)
                        ->first();
                    
                    if ($branchInventory) {
                        $branchInventory->quantity += $item->quantity;
                        $branchInventory->save();
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}
