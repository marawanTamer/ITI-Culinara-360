@extends('layouts.admin')

@section('title', 'Add User')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Add User</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Create a new staff account.</p>
    </div>
    <div>
        <a href="{{ route('admin.users.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Staff
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.users.store') }}" x-data="{ role: '{{ old('role', 'cashier') }}' }">
        @csrf
        
        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="name">Full Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="email">Email Address *</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="role">Role *</label>
                <select name="role" id="role" x-model="role" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <option value="cashier">Cashier</option>
                    <option value="branch_manager">Branch Manager</option>
                    <option value="super_admin">Super Admin</option>
                </select>
                @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            
            <div x-show="role !== 'super_admin'" x-cloak>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="branch_id">Assigned Branch *</label>
                <select name="branch_id" id="branch_id" :required="role !== 'super_admin'" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <option value="">-- Select Branch --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
                @error('branch_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="password">Password *</label>
                <input type="password" name="password" id="password" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="password_confirmation">Confirm Password *</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors font-medium">Cancel</a>
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Create User</button>
        </div>
    </form>
</div>
@endsection
