<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchInventory extends \Illuminate\Database\Eloquent\Relations\Pivot
{
    protected $table = 'branch_inventories';
    protected $fillable = ['branch_id', 'inventory_item_id', 'quantity', 'low_stock_threshold'];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->quantity <= $this->low_stock_threshold;
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\BranchScope);
    }

}
