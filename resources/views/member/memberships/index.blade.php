@extends('layouts.app')

@section('title', 'My Memberships')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">My Memberships</h1>

    <div class="grid gap-6">
        @forelse($memberships as $membership)
            <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-xl font-semibold text-white mb-2">{{ $membership->plan->name }}</h3>
                        <p class="text-sm text-[#9CA3AF] mb-4">{{ $membership->plan->description }}</p>
                        <div class="mt-4 space-y-2">
                            <p class="text-sm text-[#CFCFCF]"><span class="font-medium text-white">Start Date:</span> {{ $membership->start_date->format('M d, Y') }}</p>
                            <p class="text-sm text-[#CFCFCF]"><span class="font-medium text-white">End Date:</span> {{ $membership->end_date->format('M d, Y') }}</p>
                            <p class="text-sm text-[#CFCFCF]"><span class="font-medium text-white">Price:</span> Rs {{ number_format($membership->plan->price, 2) }}</p>
                        </div>
                    </div>
                    <div>
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $membership->status === 'active' ? 'bg-green-900/30 text-green-300 border border-green-600' : ($membership->status === 'expired' ? 'bg-red-900/30 text-red-300 border border-red-600' : 'bg-gray-900/30 text-gray-300 border border-gray-600') }}">
                            {{ ucfirst($membership->status) }}
                        </span>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('member.memberships.show', $membership) }}" class="text-[#F5A623] hover:text-[#FFB020] transition-colors">View Details →</a>
                </div>
            </div>
        @empty
            <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 text-center border border-[#2A2A2A]">
                <p class="text-[#9CA3AF] mb-4">No memberships found.</p>
                <a href="{{ route('member.memberships.plans') }}" class="inline-block bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">
                    Browse Plans
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
