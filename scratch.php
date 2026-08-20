<?php

$dir = __DIR__ . '/database/migrations';

$files = scandir($dir);
$branchMigration = '';
foreach($files as $f) {
    if (strpos($f, 'create_branches_table') !== false) {
        $branchMigration = $f;
    }
}

// Rename branches migration to run before users
if ($branchMigration && strpos($branchMigration, '0000_') === false) {
    $newBranchMigration = '0000_00_00_000000_create_branches_table.php';
    rename("$dir/$branchMigration", "$dir/$newBranchMigration");
    $branchMigration = $newBranchMigration;
}

$migrations = [
    '0001_01_01_000000_create_users_table.php' => function($content) {
        return str_replace(
            "\$table->string('name');",
            "\$table->string('name');\n            \$table->string('role')->default('cashier');\n            \$table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();",
            $content
        );
    },
    $branchMigration => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->string('name');\n            \$table->string('location');\n            \$table->string('phone')->nullable();\n            \$table->enum('status', ['open', 'closed'])->default('open');",
            $content
        );
    },
    'create_categories_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->string('name');\n            \$table->text('description')->nullable();",
            $content
        );
    },
    'create_menu_items_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->foreignId('category_id')->constrained()->cascadeOnDelete();\n            \$table->string('name');\n            \$table->text('description')->nullable();\n            \$table->decimal('price', 8, 2);\n            \$table->string('image')->nullable();",
            $content
        );
    },
    'create_inventory_items_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->string('name');\n            \$table->string('unit')->default('kg');",
            $content
        );
    },
    'create_branch_inventories_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->foreignId('branch_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('inventory_item_id')->constrained()->cascadeOnDelete();\n            \$table->decimal('quantity', 10, 2)->default(0);\n            \$table->decimal('low_stock_threshold', 10, 2)->default(10);",
            $content
        );
    },
    'create_orders_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->foreignId('branch_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('user_id')->constrained();\n            \$table->enum('type', ['dine-in', 'takeaway', 'delivery']);\n            \$table->decimal('total_amount', 10, 2);\n            \$table->string('payment_method')->default('cash');\n            \$table->enum('status', ['pending', 'preparing', 'completed', 'canceled'])->default('pending');",
            $content
        );
    },
    'create_order_items_table.php' => function($content) {
        return str_replace(
            "\$table->id();",
            "\$table->id();\n            \$table->foreignId('order_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();\n            \$table->integer('quantity');\n            \$table->decimal('price', 8, 2);",
            $content
        );
    },
];

$files = scandir($dir);
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    foreach ($migrations as $key => $callback) {
        if (strpos($file, $key) !== false) {
            $content = file_get_contents("$dir/$file");
            $newContent = $callback($content);
            file_put_contents("$dir/$file", $newContent);
            echo "Updated $file\n";
        }
    }
}
