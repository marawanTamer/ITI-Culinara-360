@extends('layouts.admin')

@section('title', 'Support')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-stack-lg gap-4">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Help & Support</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Contact technical support for the dashboard.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
    <div class="col-span-1 md:col-span-2 bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
        <h3 class="text-headline-sm font-headline-sm text-primary mb-4 border-b border-surface-container pb-2">Submit a Ticket</h3>
        <form method="POST" action="{{ route('admin.support.store') }}">
            @csrf
            
            <div class="mb-4">
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="subject">Subject *</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">
                @error('subject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-label-md font-label-md text-on-surface-variant mb-1" for="message">Message *</label>
                <textarea name="message" id="message" rows="5" required class="w-full px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest text-body-md focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500">{{ old('message') }}</textarea>
                @error('message') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-primary text-on-primary py-2 px-6 rounded-lg hover:bg-inverse-surface transition-colors font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">send</span> Send Message
                </button>
            </div>
        </form>
    </div>

    <div class="col-span-1 space-y-gutter">
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 border-b border-surface-container pb-2">Contact Info</h3>
            <ul class="space-y-4">
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-teal-600">mail</span>
                    <div>
                        <div class="text-label-md font-label-md text-on-surface-variant">Email</div>
                        <div class="text-body-md text-primary">support@restaurant-erp.com</div>
                    </div>
                </li>
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-teal-600">phone</span>
                    <div>
                        <div class="text-label-md font-label-md text-on-surface-variant">Phone</div>
                        <div class="text-body-md text-primary">+1 (800) 123-4567</div>
                    </div>
                </li>
            </ul>
        </div>
        
        <div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant p-6">
            <h3 class="text-headline-sm font-headline-sm text-primary mb-4 border-b border-surface-container pb-2">System Info</h3>
            <div class="text-body-md text-on-surface-variant space-y-2">
                <div class="flex justify-between"><span>Version:</span> <span class="font-medium text-primary">v1.2.0</span></div>
                <div class="flex justify-between"><span>Environment:</span> <span class="font-medium text-primary">{{ app()->environment() }}</span></div>
                <div class="flex justify-between"><span>PHP:</span> <span class="font-medium text-primary">{{ phpversion() }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
