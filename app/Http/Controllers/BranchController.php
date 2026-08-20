<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $query = Branch::with('manager');
        
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $branches = $query->paginate(10);
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $managers = User::where('role', 'branch_manager')->get();
        return view('admin.branches.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:open,closed',
            'target_revenue' => 'nullable|numeric|min:0',
            'expense_limit' => 'nullable|numeric|min:0',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i'
        ]);

        Branch::create($validated);
        
        return redirect()->route('admin.branches.index')->with('success', 'Branch created successfully.');
    }

    public function show(Branch $branch)
    {
        return view('admin.branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        $managers = User::where('role', 'branch_manager')->get();
        return view('admin.branches.edit', compact('branch', 'managers'));
    }

    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'required|in:open,closed',
            'target_revenue' => 'nullable|numeric|min:0',
            'expense_limit' => 'nullable|numeric|min:0',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i'
        ]);

        $branch->update($validated);

        return redirect()->route('admin.branches.index')->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        $branch->status = 'closed';
        $branch->save();

        return redirect()->route('admin.branches.index')->with('success', 'Branch deactivated successfully.');
    }

    public function menu(Branch $branch)
    {
        $menuItems = \App\Models\MenuItem::all();
        $branchMenuItems = $branch->menuItems()->get()->keyBy('id');
        return view('admin.branches.menu', compact('branch', 'menuItems', 'branchMenuItems'));
    }

    public function updateMenu(Request $request, Branch $branch)
    {
        $data = $request->validate([
            'items' => 'array',
            'items.*.is_available' => 'boolean',
            'items.*.price_override' => 'nullable|numeric|min:0'
        ]);

        $syncData = [];
        if (!empty($data['items'])) {
            foreach ($data['items'] as $itemId => $itemData) {
                $syncData[$itemId] = [
                    'is_available' => isset($itemData['is_available']) ? 1 : 0,
                    'price_override' => $itemData['price_override'] ?? null
                ];
            }
        }

        $branch->menuItems()->sync($syncData);

        return redirect()->route('admin.branches.index')->with('success', 'Branch menu updated successfully.');
    }
}
