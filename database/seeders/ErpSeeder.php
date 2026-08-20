<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\RawMaterial;
use App\Models\ItemIngredient;
use App\Models\BranchInventory;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Carbon\Carbon;

class ErpSeeder extends Seeder
{
    public function run(): void
    {
        // Avoid duplicate seeding
        if (Branch::count() > 0) {
            $this->command->info('Database already seeded!');
            return;
        }

        // 1. Branches
        $branchNames = ['Cairo Branch', 'Alexandria Branch', 'Giza Branch', 'Mansoura Branch', 'New Cairo Branch'];
        $branches = [];
        foreach ($branchNames as $name) {
            $branches[] = Branch::create([
                'name' => $name,
                'location' => 'Egypt',
                'phone' => '010000000',
                'status' => 'open'
            ]);
        }

        // 2. Users
        // Owner
        User::create([
            'name' => 'System Owner',
            'email' => 'owner@culinara.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'branch_id' => $branches[0]->id
        ]);

        // Managers and Cashiers
        foreach ($branches as $branch) {
            User::create([
                'name' => "Manager {$branch->name}",
                'email' => "manager" . $branch->id . "@culinara.test",
                'password' => Hash::make('password'),
                'role' => 'branch_manager',
                'branch_id' => $branch->id
            ]);

            User::create([
                'name' => "Cashier {$branch->name}",
                'email' => "cashier" . $branch->id . "@culinara.test",
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'branch_id' => $branch->id
            ]);
        }

        // 3. Categories
        $cats = ['Burgers', 'Sides', 'Drinks', 'Desserts'];
        $categories = [];
        foreach ($cats as $c) {
            $categories[$c] = Category::create(['name' => $c, 'description' => $c . ' category']);
        }

        // 4. Raw Materials (Suppliers first)
        $supplier = Supplier::create([
            'name' => 'ABC Food Supplier',
            'phone' => '123456789',
            'email' => 'contact@abcfood.test',
            'products_supplied' => 'Meat, Bread, Cheese, Veggies'
        ]);

        $rawMaterials = [
            'Burger Bun' => ['unit' => 'Piece', 'cost' => 0.50],
            'Beef Patty' => ['unit' => 'Gram', 'cost' => 0.02], // per gram
            'Cheese Slice' => ['unit' => 'Piece', 'cost' => 0.30],
            'Sauce' => ['unit' => 'Gram', 'cost' => 0.01],
            'Potato' => ['unit' => 'KG', 'cost' => 1.50],
            'Cola Syrup' => ['unit' => 'Liter', 'cost' => 5.00]
        ];

        $materials = [];
        foreach ($rawMaterials as $name => $data) {
            $materials[$name] = clone RawMaterial::create([
                'name' => $name,
                'sku' => strtoupper(substr(md5($name), 0, 8)),
                'unit' => $data['unit'],
                'cost' => $data['cost'],
                'minimum_stock' => 50,
                'supplier_id' => $supplier->id
            ]);
        }

        // 5. Inventory for Branches
        foreach ($branches as $branch) {
            foreach ($materials as $material) {
                // Let's add them to InventoryItem table too so old pos doesn't break
                $invItem = \App\Models\InventoryItem::firstOrCreate([
                    'name' => $material->name
                ], [
                    'unit' => $material->unit
                ]);

                BranchInventory::create([
                    'branch_id' => $branch->id,
                    'inventory_item_id' => $invItem->id, 
                    'quantity' => 1000,
                    'low_stock_threshold' => 100
                ]);
            }
        }

        // 6. Menu Items & Recipes
        $menuItems = [
            'Classic Burger' => ['cat' => 'Burgers', 'price' => 10.00, 'cost' => 3.50, 'image' => 'burger.jpg'],
            'Crispy Fries' => ['cat' => 'Sides', 'price' => 4.00, 'cost' => 1.00, 'image' => 'fries.jpg'],
            'Coca-Cola' => ['cat' => 'Drinks', 'price' => 2.50, 'cost' => 0.50, 'image' => 'cola.jpg']
        ];

        foreach ($menuItems as $name => $data) {
            $item = MenuItem::create([
                'category_id' => $categories[$data['cat']]->id,
                'name' => $name,
                'description' => 'Delicious ' . $name,
                'price' => $data['price'],
                'image' => $data['image']
            ]);

            // Assign recipes
            if ($name === 'Classic Burger') {
                ItemIngredient::create(['menu_item_id' => $item->id, 'raw_material_id' => $materials['Burger Bun']->id, 'quantity' => 1]);
                ItemIngredient::create(['menu_item_id' => $item->id, 'raw_material_id' => $materials['Beef Patty']->id, 'quantity' => 150]);
                ItemIngredient::create(['menu_item_id' => $item->id, 'raw_material_id' => $materials['Cheese Slice']->id, 'quantity' => 1]);
            } elseif ($name === 'Crispy Fries') {
                ItemIngredient::create(['menu_item_id' => $item->id, 'raw_material_id' => $materials['Potato']->id, 'quantity' => 0.2]); // 200g
            } elseif ($name === 'Coca-Cola') {
                ItemIngredient::create(['menu_item_id' => $item->id, 'raw_material_id' => $materials['Cola Syrup']->id, 'quantity' => 0.05]); // 50ml
            }
        }

        // 7. Seed Orders for Metrics
        foreach ($branches as $branch) {
            for ($i = 0; $i < 5; $i++) {
                $order = Order::create([
                    'branch_id' => $branch->id,
                    'user_id' => User::where('branch_id', $branch->id)->where('role', 'cashier')->first()->id ?? 1,
                    'type' => 'dine-in',
                    'status' => 'completed',
                    'subtotal' => 20,
                    'tax' => 2.8,
                    'total_amount' => 22.8,
                    'payment_method' => 'cash',
                    'created_at' => Carbon::now()->subHours(rand(1, 48))
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item->id,
                    'product_name_snapshot' => 'Classic Burger',
                    'quantity' => 2,
                    'price' => 10
                ]);
            }
        }

        $this->command->info('ErpSeeder completed successfully.');
    }
}
