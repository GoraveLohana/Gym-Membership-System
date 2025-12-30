@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#F5A623]">Payments</h1>
        <a href="{{ route('admin.payments.create') }}" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">
            Record Payment
        </a>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-6">
        <div class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." 
                class="flex-1 rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <select name="status" class="rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                <option value="">All Status</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
            <select name="payment_method" class="rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                <option value="">All Methods</option>
                <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                <option value="online" {{ request('payment_method') == 'online' ? 'selected' : '' }}>Online</option>
            </select>
            <button type="submit" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-2 px-4 rounded-lg transition-all">Search</button>
        </div>
    </form>

    <div class="bg-[#1A1A1A] shadow-xl overflow-hidden rounded-lg border border-[#2A2A2A]">
        <table class="min-w-full divide-y divide-[#2A2A2A]">
            <thead class="bg-[#1F1F1F]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Method</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                @forelse($payments as $payment)
                    <tr class="hover:bg-[#1F1F1F] transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $payment->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white font-semibold">Rs {{ number_format($payment->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ ucfirst($payment->payment_method) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-900/30 text-green-300 border border-green-600' : 'bg-[#F5A623]/20 text-[#F5A623] border border-[#F5A623]' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ $payment->payment_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.payments.edit', $payment) }}" class="text-[#F5A623] hover:text-[#FFB020] mr-3 transition-colors">Edit</a>
                            <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No payments found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
</div>
@endsection
