<?php

namespace App\Http\Controllers;

use App\Models\BranchInventory;
use App\Models\InventoryItem;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $branches = Branch::all();
        $query = BranchInventory::with(['inventoryItem', 'branch']);
        
        if ($request->has('branch_id') && $request->branch_id != '') {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('inventoryItem', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->has('alert') && $request->alert === 'low_stock') {
            $query->whereColumn('quantity', '<=', 'low_stock_threshold');
        }

        $inventories = $query->paginate(15);
        
        return view('admin.inventory.index', compact('inventories', 'branches'));
    }

    public function create()
    {
        $items = InventoryItem::all();
        $branches = Branch::all();
        return view('admin.inventory.create', compact('items', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|numeric|min:0',
        ]);

        $inventory = BranchInventory::firstOrNew([
            'branch_id' => $validated['branch_id'],
            'inventory_item_id' => $validated['inventory_item_id']
        ]);
        
        $inventory->quantity = $validated['quantity'];
        $inventory->low_stock_threshold = $validated['low_stock_threshold'];
        $inventory->save();

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory stock saved successfully.');
    }

    public function edit(BranchInventory $inventory)
    {
        $items = InventoryItem::all();
        $branches = Branch::all();
        return view('admin.inventory.edit', compact('inventory', 'items', 'branches'));
    }

    public function update(Request $request, BranchInventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('admin.inventory.index')->with('success', 'Inventory updated successfully.');
    }
}
