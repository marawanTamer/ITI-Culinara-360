<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    protected $fillable = [
        'branch_id', 'inventory_item_id', 'user_id', 'type',
        'quantity', 'quantity_before', 'quantity_after', 'notes', 'related_branch_id',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function relatedBranch()
    {
        return $this->belongsTo(Branch::class, 'related_branch_id');
    }

    protected static function booted(): void
    {
        static::addGlobalScope(new Scopes\BranchScope);
    }
}
