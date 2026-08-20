<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\App\Models\PromoCode::where('code', 'WELCOME')->update(['type' => 'percentage', 'value' => 50]);
\App\Models\PromoCode::where('code', 'SAVE20')->update(['type' => 'percentage', 'value' => 20]);
echo "Promo codes updated successfully.\n";
