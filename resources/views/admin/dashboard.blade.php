@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-4xl font-bold text-[#F5A623] mb-8">Admin Dashboard</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Total Members</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['total_members'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Active Memberships</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['active_memberships'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Total Revenue</dt>
                            <dd class="text-2xl font-bold text-white">Rs {{ number_format($stats['total_revenue'], 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Today's Attendance</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['today_attendances'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Pending Payments</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['pending_payments'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#1A1A1A] overflow-hidden shadow-xl rounded-lg border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-[#F5A623] rounded-lg p-3">
                        <svg class="h-6 w-6 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Expired Memberships</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['expired_memberships'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
            <h2 class="text-xl font-semibold text-white mb-4 uppercase">Recent Payments</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#2A2A2A]">
                    <thead class="bg-[#1F1F1F]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                        @forelse($recentPayments as $payment)
                            <tr class="hover:bg-[#1F1F1F] transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $payment->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-white font-semibold">Rs {{ number_format($payment->amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-900/30 text-green-300 border border-green-600' : 'bg-[#F5A623]/20 text-[#F5A623] border border-[#F5A623]' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-[#9CA3AF]">{{ $payment->payment_date->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No payments found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
            <h2 class="text-xl font-semibold text-white mb-4 uppercase">Recent Members</h2>
            <div class="space-y-4">
                @forelse($recentMembers as $member)
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-[#F5A623] flex items-center justify-center">
                            <span class="text-[#0B0B0B] font-medium">{{ substr($member->name, 0, 1) }}</span>
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-white">{{ $member->name }}</div>
                            <div class="text-sm text-[#9CA3AF]">{{ $member->email }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#9CA3AF]">No members found</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
