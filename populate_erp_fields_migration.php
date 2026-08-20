<?php

$file = __DIR__ . '/database/migrations/2026_08_17_081721_add_erp_fields_to_orders_and_items_table.php';
$content = file_get_contents($file);

$up = "Schema::table('orders', function (Blueprint \$table) {
            \$table->foreignId('customer_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            \$table->string('payment_status')->default('paid')->after('status');
        });

        Schema::table('order_items', function (Blueprint \$table) {
            \$table->string('product_name_snapshot')->nullable()->after('menu_item_id');
        });";

$down = "Schema::table('orders', function (Blueprint \$table) {
            \$table->dropForeign(['customer_id']);
            \$table->dropColumn(['customer_id', 'payment_status']);
        });

        Schema::table('order_items', function (Blueprint \$table) {
            \$table->dropColumn('product_name_snapshot');
        });";

$content = str_replace(
    'public function up(): void
    {
        //
    }',
    'public function up(): void
    {
        ' . $up . '
    }',
    $content
);

$content = str_replace(
    'public function down(): void
    {
        //
    }',
    'public function down(): void
    {
        ' . $down . '
    }',
    $content
);

file_put_contents($file, $content);
echo "Done\n";
