@extends('layouts.app')

@section('title', 'Membership Details')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Membership Details</h1>
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Plan Name</label>
                <p class="mt-1 text-lg text-white font-semibold">{{ $membership->plan->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Description</label>
                <p class="mt-1 text-sm text-[#CFCFCF]">{{ $membership->plan->description }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Start Date</label>
                <p class="mt-1 text-sm text-white">{{ $membership->start_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">End Date</label>
                <p class="mt-1 text-sm text-white">{{ $membership->end_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Status</label>
                <span class="mt-1 px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $membership->status === 'active' ? 'bg-green-900/30 text-green-300 border border-green-600' : ($membership->status === 'expired' ? 'bg-red-900/30 text-red-300 border border-red-600' : 'bg-gray-900/30 text-gray-300 border border-gray-600') }}">
                    {{ ucfirst($membership->status) }}
                </span>
            </div>
        </div>
        <div class="mt-6">
            <h2 class="text-xl font-semibold text-white mb-4 uppercase">Payments</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#2A2A2A]">
                    <thead class="bg-[#1F1F1F]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                        @forelse($membership->payments as $payment)
                            <tr class="hover:bg-[#1F1F1F] transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">Rs {{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ ucfirst($payment->payment_method) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-900/30 text-green-300 border border-green-600' : 'bg-[#F5A623]/20 text-[#F5A623] border border-[#F5A623]' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ $payment->payment_date->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No payments found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('member.memberships.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">Back</a>
        </div>
    </div>
</div>
@endsection
