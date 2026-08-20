@extends('layouts.admin')

@section('title', 'Staff Management')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Staff Management</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Manage system users, roles, and branch assignments.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.users.create') }}" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">person_add</span> Add User
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="p-4 border-b border-surface-container flex flex-col sm:flex-row justify-between items-center gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2 w-full">
            <div class="relative flex-1 min-w-[200px]">
                <span class="material-symbols-outlined absolute left-3 top-2 text-on-surface-variant">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search staff..." class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-shadow">
            </div>
            
            <select name="role" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">All Roles</option>
                <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="branch_manager" {{ request('role') == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
                <option value="cashier" {{ request('role') == 'cashier' ? 'selected' : '' }}>Cashier</option>
            </select>
            
            <select name="branch_id" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            
            <button type="submit" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">User</th>
                    <th class="p-4 font-semibold">Role</th>
                    <th class="p-4 font-semibold">Branch</th>
                    <th class="p-4 font-semibold">Joined Date</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($users as $user)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="font-medium">{{ $user->name }}</div>
                                <div class="text-label-md text-on-surface-variant">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        @if($user->role === 'super_admin')
                            <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded-full">Super Admin</span>
                        @elseif($user->role === 'branch_manager')
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Manager</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Cashier</span>
                        @endif
                    </td>
                    <td class="p-4 text-on-surface-variant">{{ $user->branch->name ?? 'Global (All)' }}</td>
                    <td class="p-4 text-on-surface-variant">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-1 text-on-surface-variant hover:text-blue-600 transition-colors" title="Edit User">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-on-surface-variant hover:text-red-600 transition-colors" title="Delete">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-on-surface-variant">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-container">
        {{ $users->links() }}
    </div>
</div>
@endsection
