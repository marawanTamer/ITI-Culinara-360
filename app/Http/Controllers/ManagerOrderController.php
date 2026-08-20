<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerOrderController extends Controller
{
    public function index(Request $request)
    {
        $branchId = Auth::user()->branch_id;
        $query = Order::with(['user', 'items'])->where('branch_id', $branchId);
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $orders = $query->latest()->paginate(15);
        
        return view('manager.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }
        
        $order->load(['user', 'orderItems']);
        return view('manager.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        if ($order->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,canceled'
        ]);

        $order->update($validated);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}
