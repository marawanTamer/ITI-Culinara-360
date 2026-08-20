@extends('layouts.admin')

@section('title', 'Pending Registrations')

@section('content')
<div class="flex justify-between items-center mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Pending Registrations</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Review and approve new staff accounts.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-stack-md rounded-r-lg">
        <div class="flex items-center">
            <span class="material-symbols-outlined text-green-500 mr-2">check_circle</span>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    </div>
@endif

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">Name</th>
                    <th class="p-4 font-semibold">Email</th>
                    <th class="p-4 font-semibold">Registered At</th>
                    <th class="p-4 font-semibold">Assign Role & Branch</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($pendingUsers as $user)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4 font-medium">{{ $user->name }}</td>
                    <td class="p-4">{{ $user->email }}</td>
                    <td class="p-4">{{ $user->created_at->format('M d, Y h:i A') }}</td>
                    <td class="p-4">
                        <form action="{{ route('admin.registrations.approve', $user) }}" method="POST" class="flex gap-2 items-center" id="approve-form-{{ $user->id }}">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-2 py-1 focus:outline-none focus:border-teal-500" required>
                                <option value="cashier">Cashier</option>
                                <option value="branch_manager">Branch Manager</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                            
                            <select name="branch_id" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-2 py-1 focus:outline-none focus:border-teal-500" required>
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $user->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button type="submit" form="approve-form-{{ $user->id }}" class="bg-green-600 text-white p-1 rounded hover:bg-green-700 transition-colors" title="Approve">
                                <span class="material-symbols-outlined text-[20px]">check</span>
                            </button>
                            <form action="{{ route('admin.registrations.reject', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to reject this registration?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white p-1 rounded hover:bg-red-700 transition-colors" title="Reject">
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-on-surface-variant">
                        <div class="flex flex-col items-center justify-center">
                            <span class="material-symbols-outlined text-[48px] text-surface-variant mb-4">check_circle</span>
                            <p class="text-body-lg font-medium text-on-surface">No pending registrations</p>
                            <p class="text-body-sm text-on-surface-variant mt-1">All caught up!</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
