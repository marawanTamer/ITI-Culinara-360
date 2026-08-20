<?php

$dir = __DIR__ . '/app/Models';

$models = [
    'User.php' => function($content) {
        $fillable = "'name', 'email', 'password', 'role', 'branch_id',";
        $content = preg_replace('/\'name\',\s*\'email\',\s*\'password\',/', $fillable, $content);
        $relations = "
    public function branch() {
        return \$this->belongsTo(Branch::class);
    }
";
        return str_replace('}', $relations . '}', $content);
    },
    'Branch.php' => function($content) {
        $body = "
    protected \$fillable = ['name', 'location', 'phone', 'status'];

    public function users() {
        return \$this->hasMany(User::class);
    }

    public function orders() {
        return \$this->hasMany(Order::class);
    }

    public function inventoryItems() {
        return \$this->belongsToMany(InventoryItem::class, 'branch_inventories')
                    ->withPivot('quantity', 'low_stock_threshold')
                    ->withTimestamps();
    }
";
        return preg_replace('/class Branch extends Model\n{/', "class Branch extends Model\n{" . $body, $content);
    },
    'Category.php' => function($content) {
        $body = "
    protected \$fillable = ['name', 'description'];

    public function menuItems() {
        return \$this->hasMany(MenuItem::class);
    }
";
        return preg_replace('/class Category extends Model\n{/', "class Category extends Model\n{" . $body, $content);
    },
    'MenuItem.php' => function($content) {
        $body = "
    protected \$fillable = ['category_id', 'name', 'description', 'price', 'image'];

    public function category() {
        return \$this->belongsTo(Category::class);
    }
";
        return preg_replace('/class MenuItem extends Model\n{/', "class MenuItem extends Model\n{" . $body, $content);
    },
    'InventoryItem.php' => function($content) {
        $body = "
    protected \$fillable = ['name', 'unit'];

    public function branches() {
        return \$this->belongsToMany(Branch::class, 'branch_inventories')
                    ->withPivot('quantity', 'low_stock_threshold')
                    ->withTimestamps();
    }
";
        return preg_replace('/class InventoryItem extends Model\n{/', "class InventoryItem extends Model\n{" . $body, $content);
    },
    'BranchInventory.php' => function($content) {
        // Change from Model to Pivot
        $content = str_replace('extends Model', 'extends \Illuminate\Database\Eloquent\Relations\Pivot', $content);
        $body = "
    protected \$table = 'branch_inventories';
    protected \$fillable = ['branch_id', 'inventory_item_id', 'quantity', 'low_stock_threshold'];
";
        return preg_replace('/class BranchInventory extends \\\\Illuminate\\\\Database\\\\Eloquent\\\\Relations\\\\Pivot\n{/', "class BranchInventory extends \\Illuminate\\Database\\Eloquent\\Relations\\Pivot\n{" . $body, $content);
    },
    'Order.php' => function($content) {
        $body = "
    protected \$fillable = ['branch_id', 'user_id', 'type', 'total_amount', 'payment_method', 'status'];

    public function branch() {
        return \$this->belongsTo(Branch::class);
    }

    public function cashier() {
        return \$this->belongsTo(User::class, 'user_id');
    }

    public function items() {
        return \$this->belongsToMany(MenuItem::class, 'order_items')
                    ->withPivot('quantity', 'price')
                    ->withTimestamps();
    }
";
        return preg_replace('/class Order extends Model\n{/', "class Order extends Model\n{" . $body, $content);
    },
    'OrderItem.php' => function($content) {
        $content = str_replace('extends Model', 'extends \Illuminate\Database\Eloquent\Relations\Pivot', $content);
        $body = "
    protected \$table = 'order_items';
    protected \$fillable = ['order_id', 'menu_item_id', 'quantity', 'price'];
";
        return preg_replace('/class OrderItem extends \\\\Illuminate\\\\Database\\\\Eloquent\\\\Relations\\\\Pivot\n{/', "class OrderItem extends \\Illuminate\\Database\\Eloquent\\Relations\\Pivot\n{" . $body, $content);
    },
];

foreach ($models as $file => $callback) {
    if (file_exists("$dir/$file")) {
        $content = file_get_contents("$dir/$file");
        $newContent = $callback($content);
        file_put_contents("$dir/$file", $newContent);
        echo "Updated $file\n";
    } else {
        echo "Not found $file\n";
    }
}
