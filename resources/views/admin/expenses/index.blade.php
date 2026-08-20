@extends('layouts.admin')

@section('title', 'Expenses')

@section('content')
<div class="flex justify-between items-end mb-stack-lg">
    <div>
        <h1 class="text-headline-xl font-headline-xl text-primary">Expenses Approval</h1>
        <p class="text-body-lg font-body-lg text-on-surface-variant mt-1">Review and manage branch expenses.</p>
    </div>
</div>

<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-outline-variant flex flex-col overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-label-md text-on-surface-variant border-b border-outline-variant">
                    <th class="p-4 font-semibold">Date</th>
                    <th class="p-4 font-semibold">Branch</th>
                    <th class="p-4 font-semibold">Category</th>
                    <th class="p-4 font-semibold">Amount</th>
                    <th class="p-4 font-semibold">Submitter</th>
                    <th class="p-4 font-semibold">Status</th>
                    <th class="p-4 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container text-body-md text-primary">
                @forelse($expenses as $expense)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="p-4">{{ \Carbon\Carbon::parse($expense->expense_date)->format('M d, Y') }}</td>
                    <td class="p-4 font-medium">{{ $expense->branch->name ?? 'N/A' }}</td>
                    <td class="p-4">{{ $expense->category }}<br><span class="text-xs text-on-surface-variant">{{ $expense->description }}</span></td>
                    <td class="p-4 font-bold text-error">{{ \App\Models\Setting::formatPrice($expense->amount) }}</td>
                    <td class="p-4">{{ $expense->submitter->name ?? 'System' }}</td>
                    <td class="p-4">
                        @if($expense->status === 'approved')
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Approved</span>
                        @elseif($expense->status === 'rejected')
                            <span class="px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Rejected</span>
                        @else
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Pending</span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        @if($expense->status === 'pending')
                        <div class="flex justify-end gap-2">
                            <form action="{{ route('admin.expenses.approve', $expense) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 transition">Approve</button>
                            </form>
                            <form action="{{ route('admin.expenses.reject', $expense) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700 transition">Reject</button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-on-surface-variant">No expenses found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-surface-container">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
