<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;

class AdminRegistrationController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('is_active', false)
            ->where('role', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $branches = Branch::all();

        return view('admin.registrations.index', compact('pendingUsers', 'branches'));
    }

    public function approve(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:cashier,branch_manager,super_admin',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $user->update([
            'is_active' => true,
            'role' => $request->role,
            'branch_id' => $request->branch_id,
        ]);

        return redirect()->route('admin.registrations.index')->with('success', "User {$user->name} has been approved.");
    }

    public function reject(User $user)
    {
        $user->delete();

        return redirect()->route('admin.registrations.index')->with('success', "Registration request rejected and user deleted.");
    }
}
