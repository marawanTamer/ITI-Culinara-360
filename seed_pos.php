<?php

// Laravel bootstrap
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\MenuItem;

// Create Categories
$categories = [
    'Burgers' => Category::firstOrCreate(['name' => 'Burgers']),
    'Drinks' => Category::firstOrCreate(['name' => 'Drinks']),
    'Desserts' => Category::firstOrCreate(['name' => 'Desserts']),
    'Sides' => Category::firstOrCreate(['name' => 'Sides'])
];

// Update or Create Menu Items
MenuItem::updateOrCreate(['name' => 'Classic Burger'], [
    'category_id' => $categories['Burgers']->id,
    'description' => 'Beef patty, lettuce, tomato',
    'price' => 12.99,
    'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=400'
]);

MenuItem::updateOrCreate(['name' => 'Iced Cola'], [
    'category_id' => $categories['Drinks']->id,
    'description' => 'Large',
    'price' => 3.50,
    'image' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?w=400'
]);

MenuItem::updateOrCreate(['name' => 'Fudge Cake'], [
    'category_id' => $categories['Desserts']->id,
    'description' => 'With vanilla ice cream',
    'price' => 7.00,
    'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400'
]);

MenuItem::updateOrCreate(['name' => 'Crispy Fries'], [
    'category_id' => $categories['Sides']->id,
    'description' => 'Medium size',
    'price' => 4.50,
    'image' => 'https://images.unsplash.com/photo-1576107232684-1279f3908594?w=400'
]);

echo "Seeded database successfully!\n";
