<?php

namespace App\Http\Controllers;

use App\Models\BranchInventory;
use App\Models\InventoryItem;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerInventoryController extends Controller
{
    public function index(Request $request)
    {
        $branchId = Auth::user()->branch_id;
        $branches = Branch::where('id', $branchId)->get(); // For the view's dropdown (which will just have one option)
        
        $query = BranchInventory::with(['inventoryItem', 'branch'])->where('branch_id', $branchId);
        
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('inventoryItem', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->has('alert') && $request->alert === 'low_stock') {
            $query->whereColumn('quantity', '<=', 'low_stock_threshold');
        }

        $inventories = $query->paginate(15);
        
        // We can reuse the admin view! Just need to make sure the view routes point to the right place for edits,
        // wait, the view has `route('admin.inventory.edit')`. 
        // For a manager, we can either pass a variable $routePrefix = 'manager' to the view, or we just create a manager view.
        // It's safer to just create a duplicate view for the manager so we don't pollute the admin view with a bunch of if statements.
        
        return view('manager.inventory.index', compact('inventories', 'branches'));
    }

    public function edit(BranchInventory $inventory)
    {
        // Ensure manager can only edit their own stock
        if ($inventory->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }
        
        $items = collect([$inventory->inventoryItem]);
        return view('manager.inventory.edit', compact('inventory', 'items'));
    }

    public function update(Request $request, BranchInventory $inventory)
    {
        if ($inventory->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
            'low_stock_threshold' => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('manager.inventory.index')->with('success', 'Inventory updated successfully.');
    }
}
