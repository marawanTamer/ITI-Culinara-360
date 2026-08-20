<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $fillable = ['name', 'unit'];

    public function branches() {
        return $this->belongsToMany(Branch::class, 'branch_inventories')
                    ->withPivot('quantity', 'low_stock_threshold')
                    ->withTimestamps();
    }

    //
}
