<?php
$models = [
    'Order.php', 'BranchInventory.php', 'PurchaseOrder.php', 'Expense.php', 'AiInsight.php', 'User.php'
];

foreach ($models as $model) {
    $file = __DIR__ . '/app/Models/' . $model;
    if (file_exists($file)) {
        $content = file_get_contents($file);
        if (!str_contains($content, 'protected static function booted()')) {
            $boot = "
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\BranchScope);
    }
";
            $content = str_replace('//', $boot, $content);
            // fallback if no //
            if (!str_contains($content, 'addGlobalScope')) {
                $content = preg_replace('/(class [a-zA-Z]+ extends [a-zA-Z]+[^{]*{)/', "$1\n$boot", $content);
            }
            file_put_contents($file, $content);
        }
    }
}
echo "Scopes applied.\n";
