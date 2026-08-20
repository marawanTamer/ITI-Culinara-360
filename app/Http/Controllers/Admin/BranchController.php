<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $query = Branch::with('manager')->withCount('users');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status === 'active' ? 'open' : 'closed';
            $query->where('status', $status);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%'.$request->location.'%');
        }

        $branches = $query->latest()->paginate(12)->withQueryString();

        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $managers = User::withoutGlobalScopes()
            ->where('role', 'branch_manager')
            ->where('is_active', true)
            ->get();

        return view('admin.branches.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:open,closed',
        ]);

        Branch::create($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function show(Branch $branch)
    {
        $branch->load(['manager', 'users', 'branchInventories.inventoryItem']);

        $revenue = Order::withoutGlobalScopes()
            ->where('branch_id', $branch->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        $ordersCount = Order::withoutGlobalScopes()
            ->where('branch_id', $branch->id)
            ->count();

        $expenses = Expense::withoutGlobalScopes()
            ->where('branch_id', $branch->id)
            ->sum('amount');

        $topItems = Order::withoutGlobalScopes()
            ->where('branch_id', $branch->id)
            ->where('status', 'completed')
            ->with('orderItems.menuItem')
            ->latest()
            ->take(50)
            ->get()
            ->flatMap->orderItems
            ->groupBy('menu_item_id')
            ->map(fn ($items) => [
                'name' => $items->first()->menuItem?->name ?? $items->first()->product_name_snapshot,
                'qty' => $items->sum('quantity'),
            ])
            ->sortByDesc('qty')
            ->take(5)
            ->values();

        return view('admin.branches.show', compact('branch', 'revenue', 'ordersCount', 'expenses', 'topItems'));
    }

    public function edit(Branch $branch)
    {
        $managers = User::withoutGlobalScopes()
            ->where('role', 'branch_manager')
            ->where('is_active', true)
            ->get();

        return view('admin.branches.edit', compact('branch', 'managers'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:open,closed',
        ]);

        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function deactivate(Branch $branch)
    {
        $branch->update(['status' => 'closed']);

        return redirect()->back()->with('success', 'Branch deactivated successfully.');
    }

    public function reactivate(Branch $branch)
    {
        $branch->update(['status' => 'open']);

        return redirect()->back()->with('success', 'Branch reactivated successfully.');
    }
}
