@extends('layouts.admin')

@section('title', 'Edit Menu Item')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Edit Menu Item</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Update {{ $menu->name }}.</p>
    </div>
    <div>
        <a href="{{ route('admin.menu.index') }}" class="text-on-surface-variant hover:text-primary transition-colors flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Menu
        </a>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.menu.update', $menu) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="name">Item Name *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="category_id">Category *</label>
                <select name="category_id" id="category_id" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="price">Price ($) *</label>
                <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $menu->price) }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="description">Description</label>
            <textarea name="description" id="description" rows="3" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">{{ old('description', $menu->description) }}</textarea>
            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="image">Item Image</label>
            @if($menu->image)
            <div class="mb-2">
                <img src="{{ Storage::url($menu->image) }}" alt="{{ $menu->name }}" class="h-24 w-24 object-cover rounded-lg border border-outline-variant">
            </div>
            @endif
            <input type="file" name="image" id="image" accept="image/*" class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
            <p class="text-xs text-on-surface-variant mt-1">Leave empty to keep current image.</p>
            @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6 flex items-center gap-2">
            <input type="checkbox" name="is_available" id="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }} class="rounded border-outline-variant text-teal-600 focus:ring-teal-500">
            <label class="text-body-md text-on-surface-variant" for="is_available">Item is currently available</label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.menu.index') }}" class="bg-surface-container-high text-on-surface-variant py-2 px-4 rounded-lg hover:bg-surface-container-highest transition-colors font-medium">Cancel</a>
            <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium">Update Item</button>
        </div>
    </form>
</div>
@endsection
