<?php

namespace App\Listeners;

use App\Events\OrderCompleted;
use App\Models\BranchInventory;
use App\Models\ItemIngredient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class DeductInventoryOnOrderCompletion
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCompleted $event): void
    {
        $order = $event->order;
        $branchId = $order->branch_id;

        foreach ($order->items as $orderItem) {
            // $orderItem is actually a MenuItem when accessed via the relationship
            // The pivot contains the quantity
            $menuItemId = $orderItem->id;
            $orderQuantity = $orderItem->pivot->quantity;

            // Find recipes/ingredients for this menu item
            $ingredients = ItemIngredient::where('menu_item_id', $menuItemId)->get();

            foreach ($ingredients as $ingredient) {
                // Determine raw_material_id (or inventory_item_id depending on how it's linked)
                // Since we created raw_materials, let's assume raw_material_id maps to inventory_item_id in branch_inventories temporarily, or we just look up the inventory by raw_material_id
                
                // Assuming branch_inventories has inventory_item_id which maps to RawMaterial for now
                $inventory = BranchInventory::where('branch_id', $branchId)
                                            ->where('inventory_item_id', $ingredient->raw_material_id) // Mapping raw_material_id to inventory_item_id
                                            ->first();

                if ($inventory) {
                    $deduction = $ingredient->quantity * $orderQuantity;
                    $inventory->quantity -= $deduction;
                    $inventory->save();

                    if ($inventory->quantity <= $inventory->low_stock_threshold) {
                        Log::warning("Low stock alert for Branch {$branchId}, Material ID {$ingredient->raw_material_id}. Current stock: {$inventory->quantity}");
                        // Here you can trigger a Notification event if needed
                    }
                }
            }
        }
    }
}
