<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\BranchInventory;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = BranchInventory::withoutGlobalScopes()
            ->with(['branch', 'inventoryItem']);

        if ($request->boolean('low_stock')) {
            $query->whereColumn('quantity', '<=', 'low_stock_threshold');
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('inventoryItem', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $inventory = $query->paginate(20)->withQueryString();
        $branches = Branch::all();
        $items = InventoryItem::all();
        $transactions = InventoryTransaction::withoutGlobalScopes()
            ->with(['branch', 'inventoryItem', 'user', 'relatedBranch'])
            ->latest()
            ->take(20)
            ->get();

        return view('admin.inventory.index', compact('inventory', 'branches', 'items', 'transactions'));
    }

    public function addStock(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $this->adjustStock($validated['branch_id'], $validated['inventory_item_id'], $validated['quantity'], 'add', $validated['notes'] ?? null);

        return redirect()->back()->with('success', 'Stock added successfully.');
    }

    public function deductStock(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $record = BranchInventory::withoutGlobalScopes()
            ->where('branch_id', $validated['branch_id'])
            ->where('inventory_item_id', $validated['inventory_item_id'])
            ->firstOrFail();

        if ($record->quantity < $validated['quantity']) {
            return redirect()->back()->with('error', 'Insufficient stock for this deduction.');
        }

        $this->adjustStock($validated['branch_id'], $validated['inventory_item_id'], -$validated['quantity'], 'deduct', $validated['notes'] ?? null);

        return redirect()->back()->with('success', 'Stock deducted successfully.');
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_branch_id' => 'required|exists:branches,id|different:to_branch_id',
            'to_branch_id' => 'required|exists:branches,id',
            'inventory_item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $source = BranchInventory::withoutGlobalScopes()
                ->where('branch_id', $validated['from_branch_id'])
                ->where('inventory_item_id', $validated['inventory_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($source->quantity < $validated['quantity']) {
                throw new \RuntimeException('Insufficient stock at source branch.');
            }

            $this->adjustStock($validated['from_branch_id'], $validated['inventory_item_id'], -$validated['quantity'], 'transfer_out', $validated['notes'] ?? 'Transfer out', $validated['to_branch_id']);
            $this->adjustStock($validated['to_branch_id'], $validated['inventory_item_id'], $validated['quantity'], 'transfer_in', $validated['notes'] ?? 'Transfer in', $validated['from_branch_id']);
        });

        return redirect()->back()->with('success', 'Stock transferred successfully.');
    }

    protected function adjustStock(int $branchId, int $itemId, int $delta, string $type, ?string $notes, ?int $relatedBranchId = null): void
    {
        $record = BranchInventory::withoutGlobalScopes()->firstOrCreate(
            ['branch_id' => $branchId, 'inventory_item_id' => $itemId],
            ['quantity' => 0, 'low_stock_threshold' => 10]
        );

        $before = $record->quantity;
        $record->quantity = max(0, $before + $delta);
        $record->save();

        InventoryTransaction::withoutGlobalScopes()->create([
            'branch_id' => $branchId,
            'inventory_item_id' => $itemId,
            'user_id' => Auth::id(),
            'type' => $type,
            'quantity' => abs($delta),
            'quantity_before' => $before,
            'quantity_after' => $record->quantity,
            'notes' => $notes,
            'related_branch_id' => $relatedBranchId,
        ]);
    }
}
