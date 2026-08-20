<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\MenuItem;

use Illuminate\Support\Facades\Schema;

Schema::disableForeignKeyConstraints();
App\Models\OrderItem::truncate();
App\Models\Order::truncate();
MenuItem::truncate();
Category::truncate();
Schema::enableForeignKeyConstraints();

// Categories
$catBurgers = Category::firstOrCreate(['name' => 'Burgers']);
$catDrinks = Category::firstOrCreate(['name' => 'Drinks']);
$catDesserts = Category::firstOrCreate(['name' => 'Desserts']);
$catSides = Category::firstOrCreate(['name' => 'Sides']);

$items = [
    // BURGERS
    ['name' => 'Classic Burger', 'category_id' => $catBurgers->id, 'price' => 9.99, 'description' => 'Beef patty, lettuce, tomato', 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400'],
    ['name' => 'Cheeseburger', 'category_id' => $catBurgers->id, 'price' => 10.99, 'description' => 'Beef patty, cheddar, lettuce', 'image' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?w=400'],
    ['name' => 'Double Cheeseburger', 'category_id' => $catBurgers->id, 'price' => 13.99, 'description' => 'Two patties, double cheese', 'image' => 'https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=400'],
    ['name' => 'Chicken Burger', 'category_id' => $catBurgers->id, 'price' => 9.50, 'description' => 'Grilled chicken breast', 'image' => 'https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=400'],
    ['name' => 'Crispy Chicken Burger', 'category_id' => $catBurgers->id, 'price' => 10.50, 'description' => 'Fried chicken, spicy mayo', 'image' => 'https://images.pexels.com/photos/1600711/pexels-photo-1600711.jpeg?w=400'],
    ['name' => 'BBQ Burger', 'category_id' => $catBurgers->id, 'price' => 11.99, 'description' => 'Beef patty, BBQ sauce, onion rings', 'image' => 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?w=400'],

    // DRINKS
    ['name' => 'Iced Cola', 'category_id' => $catDrinks->id, 'price' => 2.99, 'description' => 'Large cola with ice', 'image' => 'https://images.pexels.com/photos/4389665/pexels-photo-4389665.jpeg?auto=compress&cs=tinysrgb&w=400'],
    ['name' => 'Pepsi', 'category_id' => $catDrinks->id, 'price' => 2.99, 'description' => 'Can of Pepsi', 'image' => 'https://images.pexels.com/photos/1292294/pexels-photo-1292294.jpeg?auto=compress&cs=tinysrgb&w=400'],
    ['name' => 'Orange Juice', 'category_id' => $catDrinks->id, 'price' => 3.99, 'description' => 'Freshly squeezed', 'image' => 'https://images.pexels.com/photos/158053/fresh-orange-juice-squeezed-refreshing-citrus-158053.jpeg?auto=compress&cs=tinysrgb&w=400'],
    ['name' => 'Mango Juice', 'category_id' => $catDrinks->id, 'price' => 4.50, 'description' => 'Fresh mango juice', 'image' => 'https://images.pexels.com/photos/338713/pexels-photo-338713.jpeg?w=400'],
    ['name' => 'Lemonade', 'category_id' => $catDrinks->id, 'price' => 3.50, 'description' => 'Classic lemonade', 'image' => 'https://images.pexels.com/photos/1202573/pexels-photo-1202573.jpeg?w=400'],
    ['name' => 'Iced Tea', 'category_id' => $catDrinks->id, 'price' => 2.50, 'description' => 'Peach iced tea', 'image' => 'https://images.pexels.com/photos/1638280/pexels-photo-1638280.jpeg?w=400'],
    ['name' => 'Water', 'category_id' => $catDrinks->id, 'price' => 1.50, 'description' => 'Bottled water', 'image' => 'https://images.pexels.com/photos/1000084/pexels-photo-1000084.jpeg?auto=compress&cs=tinysrgb&w=400'],

    // DESSERTS
    ['name' => 'Fudge Cake', 'category_id' => $catDesserts->id, 'price' => 6.99, 'description' => 'Rich chocolate cake', 'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400'],
    ['name' => 'Chocolate Brownie', 'category_id' => $catDesserts->id, 'price' => 5.50, 'description' => 'Warm brownie', 'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400'],
    ['name' => 'Cheesecake', 'category_id' => $catDesserts->id, 'price' => 7.50, 'description' => 'New York style', 'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400'],
    ['name' => 'Ice Cream', 'category_id' => $catDesserts->id, 'price' => 4.00, 'description' => 'Vanilla or Chocolate', 'image' => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?w=400'],
    ['name' => 'Chocolate Donut', 'category_id' => $catDesserts->id, 'price' => 3.50, 'description' => 'Glazed with chocolate', 'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400'],

    // SIDES
    ['name' => 'Crispy Fries', 'category_id' => $catSides->id, 'price' => 3.99, 'description' => 'Golden shoestring fries', 'image' => 'https://images.pexels.com/photos/1583884/pexels-photo-1583884.jpeg?w=400'],
    ['name' => 'Curly Fries', 'category_id' => $catSides->id, 'price' => 4.99, 'description' => 'Seasoned curly fries', 'image' => 'https://images.pexels.com/photos/671956/pexels-photo-671956.jpeg?w=400'],
    ['name' => 'Onion Rings', 'category_id' => $catSides->id, 'price' => 5.50, 'description' => 'Battered and fried', 'image' => 'https://images.unsplash.com/photo-1639024471283-03518883512d?w=400'],
    ['name' => 'Chicken Nuggets', 'category_id' => $catSides->id, 'price' => 6.99, 'description' => '6 pieces with dip', 'image' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=400'],
    ['name' => 'Mozzarella Sticks', 'category_id' => $catSides->id, 'price' => 7.50, 'description' => 'With marinara sauce', 'image' => 'https://images.pexels.com/photos/4109132/pexels-photo-4109132.jpeg?w=400'],
];

foreach ($items as $item) {
    MenuItem::create($item);
}

echo "Seeded extensive restaurant items!\n";
