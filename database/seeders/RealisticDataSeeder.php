<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Branch;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\RawMaterial;
use App\Models\ItemIngredient;
use App\Models\BranchInventory;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Expense;
use Carbon\Carbon;
use Faker\Factory as Faker;

class RealisticDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_US');

        // 1. Create 15 more branches to reach ~20
        $this->command->info('Creating branches...');
        $branches = [];
        $cityPrefixes = ['Downtown', 'Uptown', 'Westside', 'Eastside', 'North', 'South', 'Central', 'Plaza', 'Mall', 'Airport'];
        $cities = ['Cairo', 'Alexandria', 'Giza', 'Luxor', 'Aswan', 'Hurghada', 'Sharm El Sheikh', 'Port Said', 'Suez', 'Mansoura', 'Tanta', 'Ismailia', 'Faiyum', 'Zagazig', 'Damietta', 'Assiut', 'Minya', 'Damanhur'];

        for ($i = 0; $i < 15; $i++) {
            $cityName = $faker->randomElement($cities);
            $branches[] = Branch::create([
                'name' => $faker->randomElement($cityPrefixes) . ' ' . $cityName . ' Branch',
                'location' => $cityName . ', Egypt',
                'phone' => $faker->phoneNumber,
                'status' => 'open'
            ]);
        }

        $allBranches = Branch::all();

        // 2. Create staff per branch (3 managers, 7 cashiers per branch = 10 employees)
        $this->command->info('Creating staff...');
        foreach ($allBranches as $branch) {
            for ($m = 0; $m < 2; $m++) {
                User::create([
                    'name' => $faker->name,
                    'email' => "manager" . $branch->id . "_" . $m . "@culinara.test",
                    'password' => Hash::make('password'),
                    'role' => 'branch_manager',
                    'branch_id' => $branch->id
                ]);
            }
            for ($c = 0; $c < 8; $c++) {
                User::create([
                    'name' => $faker->name,
                    'email' => "cashier" . $branch->id . "_" . $c . "@culinara.test",
                    'password' => Hash::make('password'),
                    'role' => 'cashier',
                    'branch_id' => $branch->id
                ]);
            }
        }

        // 3. Create large menu & raw materials
        $this->command->info('Creating huge menu and inventory items...');
        $categories = Category::all();
        if ($categories->isEmpty()) {
            $categories = collect([
                Category::create(['name' => 'Pizza', 'description' => 'Italian Pizzas']),
                Category::create(['name' => 'Pasta', 'description' => 'Fresh Pastas']),
                Category::create(['name' => 'Salads', 'description' => 'Healthy Salads']),
                Category::create(['name' => 'Appetizers', 'description' => 'Starters'])
            ]);
        }

        $foodAdjectives = ['Spicy', 'Crispy', 'Smoky', 'Grilled', 'Fried', 'Cheesy', 'Double', 'Supreme', 'Classic', 'Deluxe', 'BBQ', 'Ranch'];
        $foodNouns = ['Chicken', 'Beef', 'Mushroom', 'Veggie', 'Bacon', 'Onion', 'Garlic', 'Truffle', 'Seafood', 'Steak'];
        
        $menuItems = [];
        $rawMaterialsCreated = [];

        // Generate 50 raw materials
        for($i=1; $i<=50; $i++) {
            $rawName = $faker->colorName . ' ' . $faker->randomElement(['Sauce', 'Spice', 'Flour', 'Meat', 'Vegetable', 'Cheese', 'Oil']);
            $invItem = InventoryItem::firstOrCreate(
                ['name' => $rawName],
                ['unit' => $faker->randomElement(['KG', 'Liter', 'Piece', 'Box'])]
            );
            $rawMaterialsCreated[] = $invItem;
        }

        // Assign stock to all branches for these materials
        $this->command->info('Assigning inventory stock to all branches...');
        foreach ($allBranches as $branch) {
            foreach ($rawMaterialsCreated as $mat) {
                BranchInventory::firstOrCreate([
                    'branch_id' => $branch->id,
                    'inventory_item_id' => $mat->id
                ], [
                    'quantity' => rand(50, 5000),
                    'low_stock_threshold' => rand(10, 100)
                ]);
            }
        }

        // Generate 50 Menu Items
        for ($i = 0; $i < 50; $i++) {
            $itemName = $faker->randomElement($foodAdjectives) . ' ' . $faker->randomElement($foodNouns) . ' ' . $faker->randomElement(['Burger', 'Pizza', 'Pasta', 'Salad', 'Wrap', 'Sandwich']);
            $price = rand(5, 45) + 0.99;
            
            $menuItem = MenuItem::create([
                'category_id' => $categories->random()->id,
                'name' => $itemName,
                'description' => $faker->sentence(6),
                'price' => $price,
                'image' => 'placeholder.jpg' // Assuming a default
            ]);
            $menuItems[] = $menuItem;

            // Assign 2-5 random ingredients
            $numIng = rand(2, 5);
            $selectedMats = $faker->randomElements($rawMaterialsCreated, $numIng);
            foreach($selectedMats as $m) {
                // We mock the RawMaterial relationship here. Since POS deductor uses ItemIngredient
                $rawMatModel = RawMaterial::firstOrCreate(['name' => $m->name], ['sku' => strtoupper(substr(md5($m->name), 0, 8)), 'unit' => $m->unit, 'cost' => 1, 'minimum_stock' => 10]);
                
                ItemIngredient::firstOrCreate([
                    'menu_item_id' => $menuItem->id,
                    'raw_material_id' => $rawMatModel->id
                ], [
                    'quantity' => rand(1, 10) / 10
                ]);
            }
        }

        // 4. Generate Realistic Orders and Revenue per branch
        $this->command->info('Simulating orders and expenses for realistic analytics...');
        $types = ['dine-in', 'takeaway', 'delivery'];
        $statuses = ['completed', 'completed', 'completed', 'canceled']; // mostly completed
        
        foreach ($allBranches as $branch) {
            $branchCashiers = User::where('branch_id', $branch->id)->where('role', 'cashier')->get();
            $cashierId = $branchCashiers->count() > 0 ? $branchCashiers->random()->id : 1;
            
            // 50 to 150 orders per branch over the last 30 days
            $numOrders = rand(50, 150);
            
            for ($o = 0; $o < $numOrders; $o++) {
                $status = $faker->randomElement($statuses);
                
                // Pick 1 to 4 menu items for this order
                $orderItems = $faker->randomElements($menuItems, rand(1, 4));
                $subtotal = 0;
                foreach($orderItems as $oi) {
                    $subtotal += $oi->price * rand(1, 3);
                }
                
                $tax = $subtotal * 0.14; // 14% tax
                $total = $subtotal + $tax;
                
                $createdAt = Carbon::now()->subDays(rand(0, 30))->subMinutes(rand(0, 1440));

                $order = Order::create([
                    'branch_id' => $branch->id,
                    'user_id' => $cashierId,
                    'type' => $faker->randomElement($types),
                    'status' => $status,
                    'subtotal' => round($subtotal, 2),
                    'tax' => round($tax, 2),
                    'total_amount' => round($total, 2),
                    'payment_method' => $faker->randomElement(['cash', 'card']),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);

                if ($status == 'completed') {
                    foreach($orderItems as $oi) {
                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_item_id' => $oi->id,
                            'product_name_snapshot' => $oi->name,
                            'quantity' => rand(1, 3),
                            'price' => $oi->price,
                            'created_at' => $createdAt,
                            'updated_at' => $createdAt
                        ]);
                    }
                }
            }

            // Generate Expenses for the branch
            $expenseTypes = ['Rent', 'Utilities', 'Salaries', 'Maintenance', 'Marketing'];
            for ($e = 0; $e < rand(3, 8); $e++) {
                Expense::create([
                    'branch_id' => $branch->id,
                    'category' => $faker->randomElement($expenseTypes),
                    'amount' => rand(500, 3000),
                    'description' => $faker->sentence,
                    'expense_date' => Carbon::now()->subDays(rand(0, 30)),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ]);
            }
        }

        $this->command->info('Realistic data seeded successfully!');
    }
}
