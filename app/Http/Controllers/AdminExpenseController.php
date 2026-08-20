<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class AdminExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with(['branch', 'submitter'])->latest()->paginate(15);
        return view('admin.expenses.index', compact('expenses'));
    }

    public function approve(Expense $expense)
    {
        $expense->update(['status' => 'approved']);
        return redirect()->route('admin.expenses.index')->with('success', 'Expense approved.');
    }

    public function reject(Expense $expense)
    {
        $expense->update(['status' => 'rejected']);
        return redirect()->route('admin.expenses.index')->with('success', 'Expense rejected.');
    }
}
