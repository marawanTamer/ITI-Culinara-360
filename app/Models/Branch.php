<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['name', 'location', 'phone', 'status', 'manager_id', 'target_revenue', 'expense_limit', 'opening_time', 'closing_time'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function inventoryItems()
    {
        return $this->belongsToMany(InventoryItem::class, 'branch_inventories')
            ->withPivot('quantity', 'low_stock_threshold')
            ->withTimestamps();
    }

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class, 'branch_menu_item')
            ->withPivot('is_available', 'price_override')
            ->withTimestamps();
    }

    public function inventories()
    {
        return $this->hasMany(BranchInventory::class);
    }

    public function reports()
    {
        return $this->hasMany(BranchReport::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'open';
    }
}
