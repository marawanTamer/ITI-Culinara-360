@extends('layouts.admin')

@section('title', 'Edit Branch')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Edit Branch</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Update information for {{ $branch->name }}.</p>
    </div>
    <div>
        <a href="{{ route('admin.branches.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Branches
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.branches.update', $branch) }}">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="name">Branch Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $branch->name) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="location">Location *</label>
            <input type="text" name="location" id="location" value="{{ old('location', $branch->location) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('location') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="phone">Phone Number</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $branch->phone) }}" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="manager_id">Branch Manager</label>
            <select name="manager_id" id="manager_id" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="">-- No Manager Assigned --</option>
                @foreach($managers as $manager)
                    <option value="{{ $manager->id }}" {{ old('manager_id', $branch->manager_id) == $manager->id ? 'selected' : '' }}>{{ $manager->name }}</option>
                @endforeach
            </select>
            @error('manager_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="status">Status *</label>
            <select name="status" id="status" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                <option value="open" {{ old('status', $branch->status) === 'open' ? 'selected' : '' }}>Open (Active)</option>
                <option value="closed" {{ old('status', $branch->status) === 'closed' ? 'selected' : '' }}>Closed (Emergency Lockdown)</option>
            </select>
            @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            <p class="text-xs text-on-surface-variant mt-1">Setting status to "Closed" will immediately block all POS transactions for this branch.</p>
        </div>

        <div class="p-4 bg-surface-container-low rounded-lg mb-6 border border-outline-variant">
            <h3 class="text-title-md font-title-md text-primary mb-3">Operational Hours</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="opening_time">Opening Time</label>
                    <input type="time" name="opening_time" id="opening_time" value="{{ old('opening_time', $branch->opening_time ? \Carbon\Carbon::parse($branch->opening_time)->format('H:i') : '') }}" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    @error('opening_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="closing_time">Closing Time</label>
                    <input type="time" name="closing_time" id="closing_time" value="{{ old('closing_time', $branch->closing_time ? \Carbon\Carbon::parse($branch->closing_time)->format('H:i') : '') }}" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    @error('closing_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <p class="text-xs text-on-surface-variant mt-2">Leave blank for 24/7 operation. POS will be locked outside these hours.</p>
        </div>

        <div class="p-4 bg-surface-container-low rounded-lg mb-6 border border-outline-variant">
            <h3 class="text-title-md font-title-md text-primary mb-3">Owner Controls (Financial Targets)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="target_revenue">Daily Target Revenue ($)</label>
                    <input type="number" step="0.01" min="0" name="target_revenue" id="target_revenue" value="{{ old('target_revenue', $branch->target_revenue) }}" placeholder="e.g. 5000" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    @error('target_revenue') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="expense_limit">Daily Expense Limit ($)</label>
                    <input type="number" step="0.01" min="0" name="expense_limit" id="expense_limit" value="{{ old('expense_limit', $branch->expense_limit) }}" placeholder="e.g. 500" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    @error('expense_limit') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.branches.index') }}" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors font-medium">Cancel</a>
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Update Branch</button>
        </div>
    </form>
</div>
@endsection
