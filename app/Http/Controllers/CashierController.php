<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;

class CashierController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $activeBranchId = Auth::user()->role === 'super_admin' 
            ? session('active_branch_id', Auth::user()->branch_id ?? 1) 
            : Auth::user()->branch_id;
        $exchangeRate = \App\Models\Setting::getExchangeRate();
        
        $menuItems = MenuItem::with(['category', 'branches' => function($q) use ($activeBranchId) {
            $q->where('branches.id', $activeBranchId);
        }])->get()->map(function($item) use ($exchangeRate) {
            $branchPivot = $item->branches->first()?->pivot;
            
            $basePrice = $item->price;
            if ($branchPivot) {
                if (!$branchPivot->is_available) {
                    return null;
                }
                $basePrice = $branchPivot->price_override ?? $item->price;
            }
            
            $item->price = $basePrice * $exchangeRate;
            return $item;
        })->filter()->values();

        $branches = \App\Models\Branch::all();
        $notifications = Auth::user() ? Auth::user()->unreadNotifications : collect();
        
        $occupiedTables = Order::where('branch_id', $activeBranchId)
            ->where('type', 'dine-in')
            ->where('is_table_cleared', false)
            ->where('status', '!=', 'canceled')
            ->whereNotNull('table_number')
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->pluck('table_number')
            ->toArray();

        $recentOrders = Order::with('orderItems')
            ->where('branch_id', $activeBranchId)
            ->whereDate('created_at', \Carbon\Carbon::today())
            ->latest()
            ->take(15)
            ->get();

        return view('cashier.pos', compact('menuItems', 'categories', 'branches', 'notifications', 'occupiedTables', 'recentOrders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|string|in:Dine-in,Takeaway',
            'table_number' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $activeBranchId = session('active_branch_id', Auth::user()->branch_id ?? 1);
            $branch = \App\Models\Branch::find($activeBranchId);
            
            if (!$branch || $branch->status !== 'open') {
                return response()->json([
                    'success' => false,
                    'message' => 'This branch is currently locked down by the Owner. No POS transactions can be processed.'
                ], 403);
            }

            if ($branch->opening_time && $branch->closing_time) {
                $now = \Carbon\Carbon::now()->format('H:i:s');
                if ($now < $branch->opening_time || $now > $branch->closing_time) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The branch is currently closed outside of operational hours (' . \Carbon\Carbon::parse($branch->opening_time)->format('h:i A') . ' to ' . \Carbon\Carbon::parse($branch->closing_time)->format('h:i A') . ').'
                    ], 403);
                }
            }

            $subtotal = 0;
            $itemsData = [];
            $exchangeRate = \App\Models\Setting::getExchangeRate();

            foreach ($validated['items'] as $item) {
                $menuItem = MenuItem::with(['branches' => function($q) use ($activeBranchId) {
                    $q->where('branches.id', $activeBranchId);
                }])->findOrFail($item['id']);
                
                $branchPivot = $menuItem->branches->first()?->pivot;
                $basePrice = $branchPivot->price_override ?? $menuItem->price;
                $convertedPrice = $basePrice * $exchangeRate;

                $itemTotal = $convertedPrice * $item['quantity'];
                $subtotal += $itemTotal;

                $itemsData[] = [
                    'menu_item' => $menuItem,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                    'price' => $convertedPrice
                ];
            }

            $discount = 0;
            if ($request->filled('promo_code')) {
                $promoCodeInput = strtoupper(trim($request->promo_code));
                $promo = \App\Models\PromoCode::where('code', $promoCodeInput)->where('is_active', true)->first();
                if ($promo) {
                    if ($promo->type === 'percentage') {
                        $discount = $subtotal * ($promo->value / 100);
                    } else {
                        $discount = min($subtotal, $promo->value);
                    }
                }
            }

            $taxRate = 0.14; 
            $tax = max(0, ($subtotal - $discount)) * $taxRate;
            $total = max(0, ($subtotal - $discount)) + $tax;

            $activeBranchId = Auth::user()->role === 'super_admin' 
                ? session('active_branch_id', Auth::user()->branch_id ?? 1) 
                : Auth::user()->branch_id;

            $order = Order::create([
                'branch_id' => $activeBranchId,
                'user_id' => Auth::id(),
                'type' => strtolower($validated['order_type']),
                'table_number' => $validated['table_number'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total_amount' => $total,
                'status' => 'completed',
                'is_table_cleared' => strtolower($validated['order_type']) === 'takeaway', 
                'payment_method' => 'cash' 
            ]);
            
            $orderItemsList = [];
            foreach ($itemsData as $data) {
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $data['menu_item']->id,
                    'product_name_snapshot' => $data['menu_item']->name,
                    'quantity' => $data['quantity'],
                    'price' => $data['price'],
                    'notes' => $data['notes']
                ]);
                $orderItemsList[] = $orderItem;
            }

            // Dispatch event for ERP automatic stock deduction (Recipe based)
            event(new \App\Events\OrderCompleted($order));

            DB::commit();

            return response()->json([
                'success' => true,
                'order' => [
                    'id' => $order->id,
                    'created_at' => $order->created_at,
                    'date' => $order->created_at->format('M d, Y h:i A'),
                    'type' => $order->type,
                    'table_number' => $order->table_number,
                    'subtotal' => $order->subtotal,
                    'tax' => $order->tax,
                    'discount' => $order->discount,
                    'total_amount' => $order->total_amount,
                    'total' => $order->total_amount,
                    'status' => $order->status,
                    'cashier' => Auth::user()->name,
                    'items' => $orderItemsList,
                    'order_items' => $orderItemsList,
                    'is_table_cleared' => strtolower($validated['order_type']) === 'takeaway'
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error placing order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verifyPromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric'
        ]);

        $code = strtoupper(trim($request->code));
        $promo = \App\Models\PromoCode::where('code', $code)->where('is_active', true)->first();

        if (!$promo) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired promo code']);
        }

        $discount = 0;
        if ($promo->type === 'percentage') {
            $discount = $request->subtotal * ($promo->value / 100);
        } else {
            $discount = min($request->subtotal, $promo->value);
        }

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'message' => 'Promo code applied!'
        ]);
    }

    public function switchBranch(Request $request)
    {
        if (Auth::user()->role !== 'super_admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        $request->validate(['branch_id' => 'required|exists:branches,id']);
        // Store in session
        session(['active_branch_id' => $request->branch_id]);
        return response()->json(['success' => true]);
    }

    public function checkoutTable(Request $request)
    {
        $request->validate(['table_number' => 'required|string']);
        $activeBranchId = session('active_branch_id', Auth::user()->branch_id);

        Order::where('branch_id', $activeBranchId)
             ->where('table_number', $request->table_number)
             ->where('is_table_cleared', false)
             ->update(['is_table_cleared' => true]);

        return response()->json(['success' => true]);
    }

    public function cancelOrder(Request $request, $id)
    {
        $activeBranchId = session('active_branch_id', Auth::user()->branch_id);
        $order = Order::where('branch_id', $activeBranchId)->findOrFail($id);
        
        $order->update(['status' => 'canceled']);
        return response()->json(['success' => true]);
    }

    public function markNotificationRead($id)
    {
        $notification = Auth::user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    public function chat(Request $request, \App\Services\AiService $aiService)
    {
        $request->validate(['message' => 'required|string']);
        
        try {
            $response = $aiService->askChatbot($request->message);
            
            return response()->json([
                'reply' => $response
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Chat Error: ' . $e->getMessage());
            return response()->json([
                'reply' => 'Sorry, the AI Assistant is temporarily unavailable. Please try again later.'
            ], 500);
        }
    }
}
