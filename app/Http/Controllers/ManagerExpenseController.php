<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ManagerExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::where('branch_id', Auth::user()->branch_id)->latest()->paginate(15);
        return view('manager.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('manager.expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $branch = Auth::user()->branch;
        
        // Auto-approve if <= $50, else pending.
        $status = $validated['amount'] <= 50 ? 'approved' : 'pending';

        // Check if expense limit exists and we're exceeding it (only if it gets auto-approved, or maybe just block submitting?)
        // Let's just track it for now. The owner will see it.
        
        Expense::create([
            'branch_id' => $branch->id,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'],
            'status' => $status,
            'submitted_by' => Auth::id()
        ]);

        $msg = $status === 'approved' ? 'Expense saved and auto-approved.' : 'Expense submitted for Owner approval.';
        return redirect()->route('manager.expenses.index')->with('success', $msg);
    }
}
