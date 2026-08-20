<?php

$dir = __DIR__ . '/app/Http/Controllers';

$controllers = [
    'AdminController.php' => "<?php\n\nnamespace App\Http\Controllers;\n\nuse Illuminate\Http\Request;\nuse App\Models\Branch;\nuse App\Models\Order;\nuse App\Models\User;\n\nclass AdminController extends Controller\n{\n    public function index()\n    {\n        \$branchesCount = Branch::count();\n        \$ordersCount = Order::count();\n        \$usersCount = User::count();\n        \$totalRevenue = Order::where('status', 'completed')->sum('total_amount');\n        \n        return view('admin.dashboard', compact('branchesCount', 'ordersCount', 'usersCount', 'totalRevenue'));\n    }\n}\n",
    'ManagerController.php' => "<?php\n\nnamespace App\Http\Controllers;\n\nuse Illuminate\Http\Request;\nuse Illuminate\Support\Facades\Auth;\nuse App\Models\Order;\nuse App\Models\BranchInventory;\n\nclass ManagerController extends Controller\n{\n    public function index()\n    {\n        \$branchId = Auth::user()->branch_id;\n        \$ordersCount = Order::where('branch_id', \$branchId)->count();\n        \$lowStockItems = BranchInventory::with('inventoryItem')->where('branch_id', \$branchId)->whereColumn('quantity', '<=', 'low_stock_threshold')->get();\n        \n        return view('manager.dashboard', compact('ordersCount', 'lowStockItems'));\n    }\n}\n",
    'CashierController.php' => "<?php\n\nnamespace App\Http\Controllers;\n\nuse Illuminate\Http\Request;\nuse Illuminate\Support\Facades\Auth;\nuse App\Models\MenuItem;\n\nclass CashierController extends Controller\n{\n    public function index()\n    {\n        \$menuItems = MenuItem::with('category')->get();\n        return view('cashier.pos', compact('menuItems'));\n    }\n}\n"
];

foreach ($controllers as $file => $content) {
    file_put_contents("$dir/$file", $content);
    echo "Updated $file\n";
}

// Create Views
$viewsDir = __DIR__ . '/resources/views';
@mkdir("$viewsDir/admin");
@mkdir("$viewsDir/manager");
@mkdir("$viewsDir/cashier");

$views = [
    'admin/dashboard.blade.php' => "<x-app-layout>\n    <x-slot name=\"header\">\n        <h2 class=\"font-semibold text-xl text-gray-800 leading-tight\">Super Admin Dashboard</h2>\n    </x-slot>\n\n    <div class=\"py-12\">\n        <div class=\"max-w-7xl mx-auto sm:px-6 lg:px-8\">\n            <div class=\"bg-white overflow-hidden shadow-sm sm:rounded-lg\">\n                <div class=\"p-6 text-gray-900\">\n                    <h3 class=\"text-lg font-bold mb-4\">Global Statistics</h3>\n                    <div class=\"grid grid-cols-4 gap-4\">\n                        <div class=\"bg-blue-100 p-4 rounded\">Total Branches: {{ \$branchesCount }}</div>\n                        <div class=\"bg-green-100 p-4 rounded\">Total Orders: {{ \$ordersCount }}</div>\n                        <div class=\"bg-yellow-100 p-4 rounded\">Total Users: {{ \$usersCount }}</div>\n                        <div class=\"bg-purple-100 p-4 rounded\">Total Revenue: \${{ number_format(\$totalRevenue, 2) }}</div>\n                    </div>\n                </div>\n            </div>\n        </div>\n    </div>\n</x-app-layout>",
    
    'manager/dashboard.blade.php' => "<x-app-layout>\n    <x-slot name=\"header\">\n        <h2 class=\"font-semibold text-xl text-gray-800 leading-tight\">Branch Manager Dashboard</h2>\n    </x-slot>\n\n    <div class=\"py-12\">\n        <div class=\"max-w-7xl mx-auto sm:px-6 lg:px-8\">\n            <div class=\"bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6\">\n                <div class=\"p-6 text-gray-900\">\n                    <h3 class=\"text-lg font-bold mb-4\">Branch Overview</h3>\n                    <div class=\"bg-green-100 p-4 rounded w-1/4\">Branch Orders: {{ \$ordersCount }}</div>\n                </div>\n            </div>\n\n            <div class=\"bg-white overflow-hidden shadow-sm sm:rounded-lg\">\n                <div class=\"p-6 text-gray-900\">\n                    <h3 class=\"text-lg font-bold text-red-600 mb-4\">Low Stock Alerts</h3>\n                    <ul>\n                        @forelse(\$lowStockItems as \$item)\n                            <li class=\"mb-2 p-2 bg-red-50 text-red-800 rounded\">{{ \$item->inventoryItem->name }} - Only {{ \$item->quantity }} {{ \$item->inventoryItem->unit }} left</li>\n                        @empty\n                            <li class=\"text-green-600\">Stock levels are good.</li>\n                        @endforelse\n                    </ul>\n                </div>\n            </div>\n        </div>\n    </div>\n</x-app-layout>",
    
    'cashier/pos.blade.php' => "<x-app-layout>\n    <x-slot name=\"header\">\n        <h2 class=\"font-semibold text-xl text-gray-800 leading-tight\">POS System</h2>\n    </x-slot>\n\n    <div class=\"py-12\">\n        <div class=\"max-w-7xl mx-auto sm:px-6 lg:px-8\">\n            <div class=\"bg-white overflow-hidden shadow-sm sm:rounded-lg flex\">\n                <div class=\"w-2/3 p-6 border-r\">\n                    <h3 class=\"text-lg font-bold mb-4\">Menu</h3>\n                    <div class=\"grid grid-cols-3 gap-4\">\n                        @foreach(\$menuItems as \$item)\n                            <div class=\"border p-4 rounded shadow-sm text-center cursor-pointer hover:bg-gray-50\">\n                                <div class=\"font-bold\">{{ \$item->name }}</div>\n                                <div class=\"text-gray-600\">\${{ number_format(\$item->price, 2) }}</div>\n                            </div>\n                        @endforeach\n                    </div>\n                </div>\n                <div class=\"w-1/3 p-6 bg-gray-50\">\n                    <h3 class=\"text-lg font-bold mb-4\">Current Order</h3>\n                    <div class=\"text-gray-500 italic\">No items added yet.</div>\n                    <button class=\"mt-4 w-full bg-blue-600 text-white py-2 rounded\">Place Order</button>\n                </div>\n            </div>\n        </div>\n    </div>\n</x-app-layout>"
];

foreach ($views as $file => $content) {
    file_put_contents("$viewsDir/$file", $content);
    echo "Created view $file\n";
}
