@extends('layouts.admin')

@section('title', 'Branches')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Branches</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Manage all restaurant locations.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.branches.create') }}" class="bg-primary text-on-primary font-label-md text-label-md py-2 px-4 rounded-lg hover:bg-inverse-surface transition-colors shadow-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">add</span> Add New Branch
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="p-4 border-b border-surface-container flex flex-col sm:flex-row justify-between items-center gap-4">
        <form method="GET" action="{{ route('admin.branches.index') }}" class="flex gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-2 text-on-surface-variant">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search branches..." class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 transition-shadow">
            </div>
            <select name="status" class="border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md px-3 py-2 focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">All Statuses</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">Name</th>
                    <th class="p-4 font-semibold">Location</th>
                    <th class="p-4 font-semibold">Phone</th>
                    <th class="p-4 font-semibold">Manager</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($branches as $branch)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold">
                                {{ substr($branch->name, 0, 1) }}
                            </div>
                            <span class="font-medium">{{ $branch->name }}</span>
                        </div>
                    </td>
                    <td class="p-4">{{ $branch->location }}</td>
                    <td class="p-4">{{ $branch->phone ?? 'N/A' }}</td>
                    <td class="p-4">{{ $branch->manager->name ?? 'Unassigned' }}</td>
                    <td class="p-4">
                        @if($branch->status === 'open')
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Active</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Inactive</span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.branches.menu', $branch) }}" class="p-1 text-on-surface-variant hover:text-purple-600 transition-colors" title="Manage Menu">
                                <span class="material-symbols-outlined text-[20px]">restaurant_menu</span>
                            </a>
                            <a href="{{ route('admin.branches.show', $branch) }}" class="p-1 text-on-surface-variant hover:text-teal-600 transition-colors" title="View">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </a>
                            <a href="{{ route('admin.branches.edit', $branch) }}" class="p-1 text-on-surface-variant hover:text-blue-600 transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to deactivate this branch?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-on-surface-variant hover:text-orange-600 transition-colors" title="Deactivate">
                                    <span class="material-symbols-outlined text-[20px]">block</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-on-surface-variant">
                        No branches found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-container">
        {{ $branches->links() }}
    </div>
</div>
@endsection
