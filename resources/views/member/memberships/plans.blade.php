@extends('layouts.app')

@section('title', 'Membership Plans')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-12">
        <h2 class="text-2xl font-bold text-[#F5A623] uppercase mb-2">MEMBERSHIP PLANS</h2>
        <h1 class="text-4xl md:text-5xl font-bold text-white uppercase">FIND THE PERFECT<br>MEMBERSHIP FOR YOU</h1>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6">
        @forelse($plans as $index => $plan)
            <div class="bg-[#1A1A1A] border border-[#2A2A2A] rounded-lg p-8 text-center relative overflow-hidden hover:border-[#F5A623]/50 transition-all">
                <div class="absolute top-4 right-4 w-16 h-16 bg-[#F5A623] rounded-full flex items-center justify-center">
                    @if($index === 0)
                        <svg class="w-8 h-8 text-[#0B0B0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    @elseif($index === 1)
                        <svg class="w-8 h-8 text-[#0B0B0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 8m16 4l-8 4-8-4m16-4l-8-4-8 4m0 4l8 4 8-4m0-4v8m-8 4V7"></path>
                        </svg>
                    @else
                        <svg class="w-8 h-8 text-[#0B0B0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @endif
                </div>
                
                <div class="mt-8">
                    <p class="text-4xl font-bold text-white mb-2">
                        Rs {{ number_format($plan->price, 0) }}
                        @if($plan->duration_months == 1)
                            <span class="text-2xl">/ DAY</span>
                        @elseif($plan->duration_months < 12)
                            <span class="text-2xl">/ MONTH</span>
                        @else
                            <span class="text-2xl">/ YEAR</span>
                        @endif
                    </p>
                    <h3 class="text-xl font-bold text-[#F5A623] uppercase mb-4">{{ $plan->name }}</h3>
                    <p class="text-white text-sm mb-8 min-h-[60px]">{{ $plan->description ?: 'Ideal for fitness enthusiasts who enjoy a variety of options.' }}</p>
                    <button class="w-full bg-white border-2 border-[#0B0B0B] text-[#0B0B0B] font-bold py-3 px-6 rounded uppercase hover:bg-gray-100 transition-all">
                        PURCHASE NOW
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-[#1A1A1A] border border-[#2A2A2A] rounded-lg p-8 text-center">
                <p class="text-[#9CA3AF]">No plans available at the moment.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
