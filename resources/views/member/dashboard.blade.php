@extends('layouts.app')

@section('title', 'Member Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-4xl font-bold text-[#F5A623] mb-8">Welcome, {{ auth()->user()->name }}!</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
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
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Total Payments</dt>
                            <dd class="text-2xl font-bold text-white">Rs {{ number_format($stats['total_payments'], 2) }}</dd>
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
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Total Visits</dt>
                            <dd class="text-2xl font-bold text-white">{{ $stats['total_visits'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        @if($activeMembership)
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
                            <dt class="text-sm font-medium text-[#9CA3AF] truncate uppercase">Membership Status</dt>
                            <dd class="text-lg font-bold text-white">{{ ucfirst($activeMembership->status) }}</dd>
                            <dd class="text-sm text-[#9CA3AF]">Expires: {{ $activeMembership->end_date->format('M d, Y') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 mb-8 border border-[#2A2A2A]">
        <h2 class="text-xl font-semibold text-white mb-4 uppercase">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <form action="{{ route('member.attendances.check-in') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="w-full bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-3 px-4 rounded-lg transition-all shadow-lg">
                    Check In
                </button>
            </form>
            <form action="{{ route('member.attendances.check-out') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="w-full bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#F5A623] text-[#F5A623] font-bold py-3 px-4 rounded-lg transition-all">
                    Check Out
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
            <h2 class="text-xl font-semibold text-white mb-4 uppercase">Recent Payments</h2>
            <div class="space-y-4">
                @forelse($recentPayments as $payment)
                    <div class="flex items-center justify-between border-b border-[#2A2A2A] pb-3">
                        <div>
                            <div class="text-sm font-medium text-white">Rs {{ number_format($payment->amount, 2) }}</div>
                            <div class="text-sm text-[#9CA3AF]">{{ $payment->payment_date->format('M d, Y') }}</div>
                        </div>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-900/30 text-green-300 border border-green-600' : 'bg-[#F5A623]/20 text-[#F5A623] border border-[#F5A623]' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-[#9CA3AF]">No payments found</p>
                @endforelse
            </div>
        </div>

        <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
            <h2 class="text-xl font-semibold text-white mb-4 uppercase">Recent Attendance</h2>
            <div class="space-y-4">
                @forelse($recentAttendances as $attendance)
                    <div class="flex items-center justify-between border-b border-[#2A2A2A] pb-3">
                        <div>
                            <div class="text-sm font-medium text-white">{{ $attendance->date->format('M d, Y') }}</div>
                            <div class="text-sm text-[#9CA3AF]">
                                @if($attendance->check_in_time)
                                    In: {{ \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') }}
                                @endif
                                @if($attendance->check_out_time)
                                    | Out: {{ \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') }}
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#9CA3AF]">No attendance records found</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
