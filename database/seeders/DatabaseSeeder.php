<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\InventoryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $branch1 = Branch::create(['name' => 'Cairo Branch', 'location' => 'Cairo Downtown', 'phone' => '01000000000']);
        $branch2 = Branch::create(['name' => 'Alexandria Branch', 'location' => 'Alexandria Corniche', 'phone' => '01111111111']);

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin'
        ]);

        User::create([
            'name' => 'Cairo Manager',
            'email' => 'manager1@example.com',
            'password' => Hash::make('password'),
            'role' => 'branch_manager',
            'branch_id' => $branch1->id
        ]);

        User::create([
            'name' => 'Alex Cashier',
            'email' => 'cashier2@example.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'branch_id' => $branch2->id
        ]);

        $cat = Category::create(['name' => 'Burgers', 'description' => 'Delicious Burgers']);
        $burger = MenuItem::create(['category_id' => $cat->id, 'name' => 'Classic Burger', 'price' => 10.00]);

        $inv1 = InventoryItem::create(['name' => 'Beef Patty', 'unit' => 'piece']);
        $inv2 = InventoryItem::create(['name' => 'Burger Bun', 'unit' => 'piece']);

        $branch1->inventoryItems()->attach($inv1->id, ['quantity' => 100, 'low_stock_threshold' => 10]);
        $branch1->inventoryItems()->attach($inv2->id, ['quantity' => 5, 'low_stock_threshold' => 10]); // Low stock!

        $branch2->inventoryItems()->attach($inv1->id, ['quantity' => 200, 'low_stock_threshold' => 10]);
        $branch2->inventoryItems()->attach($inv2->id, ['quantity' => 200, 'low_stock_threshold' => 10]);
    }
}
