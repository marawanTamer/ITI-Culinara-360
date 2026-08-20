<?php

$dir = __DIR__ . '/database/migrations/';
$files = scandir($dir);

foreach ($files as $file) {
    if (str_contains($file, 'create_customers_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->string(\'name\');
            $table->string(\'phone\')->nullable();
            $table->string(\'email\')->nullable();
            $table->text(\'address\')->nullable();
            $table->integer(\'total_orders\')->default(0);
            $table->decimal(\'total_spending\', 10, 2)->default(0);
            $table->timestamp(\'last_order_date\')->nullable();
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }
    
    if (str_contains($file, 'create_suppliers_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->string(\'name\');
            $table->string(\'phone\')->nullable();
            $table->string(\'email\')->nullable();
            $table->text(\'address\')->nullable();
            $table->text(\'products_supplied\')->nullable();
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_raw_materials_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->string(\'name\');
            $table->string(\'sku\')->unique()->nullable();
            $table->string(\'unit\')->default(\'KG\'); // Gram, KG, Liter, Piece, Box
            $table->decimal(\'cost\', 10, 2)->default(0);
            $table->decimal(\'minimum_stock\', 10, 2)->default(0);
            $table->decimal(\'maximum_stock\', 10, 2)->nullable();
            $table->foreignId(\'supplier_id\')->nullable()->constrained(\'suppliers\')->nullOnDelete();
            $table->enum(\'status\', [\'active\', \'inactive\'])->default(\'active\');
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_item_ingredients_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'menu_item_id\')->constrained(\'menu_items\')->cascadeOnDelete();
            $table->foreignId(\'raw_material_id\')->constrained(\'raw_materials\')->cascadeOnDelete();
            $table->decimal(\'quantity\', 10, 2); // quantity required per menu item
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_purchase_orders_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->string(\'po_number\')->unique();
            $table->foreignId(\'supplier_id\')->constrained(\'suppliers\')->cascadeOnDelete();
            $table->foreignId(\'branch_id\')->constrained(\'branches\')->cascadeOnDelete();
            $table->enum(\'status\', [\'requested\', \'approved\', \'received\', \'cancelled\'])->default(\'requested\');
            $table->decimal(\'total_cost\', 10, 2)->default(0);
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_purchase_order_items_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'purchase_order_id\')->constrained(\'purchase_orders\')->cascadeOnDelete();
            $table->foreignId(\'raw_material_id\')->constrained(\'raw_materials\')->cascadeOnDelete();
            $table->decimal(\'quantity\', 10, 2);
            $table->decimal(\'unit_cost\', 10, 2);
            $table->decimal(\'subtotal\', 10, 2);
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_stock_transfers_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'source_branch_id\')->constrained(\'branches\')->cascadeOnDelete();
            $table->foreignId(\'destination_branch_id\')->constrained(\'branches\')->cascadeOnDelete();
            $table->enum(\'status\', [\'requested\', \'approved\', \'shipped\', \'received\', \'cancelled\'])->default(\'requested\');
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_stock_transfer_items_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'stock_transfer_id\')->constrained(\'stock_transfers\')->cascadeOnDelete();
            $table->foreignId(\'raw_material_id\')->constrained(\'raw_materials\')->cascadeOnDelete();
            $table->decimal(\'quantity\', 10, 2);
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_expenses_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'branch_id\')->nullable()->constrained(\'branches\')->cascadeOnDelete();
            $table->string(\'category\'); // e.g., Rent, Salaries
            $table->decimal(\'amount\', 10, 2);
            $table->date(\'expense_date\')->nullable();
            $table->text(\'description\')->nullable();
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }

    if (str_contains($file, 'create_ai_insights_table')) {
        $content = file_get_contents($dir . $file);
        $content = str_replace(
            '$table->timestamps();',
            '$table->foreignId(\'branch_id\')->nullable()->constrained(\'branches\')->cascadeOnDelete();
            $table->text(\'insight_text\');
            $table->string(\'type\')->default(\'general\');
            $table->timestamps();',
            $content
        );
        file_put_contents($dir . $file, $content);
    }
}

echo "Migrations updated!\n";
