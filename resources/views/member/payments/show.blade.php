@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Payment Details</h1>
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Amount</label>
                <p class="mt-1 text-2xl font-bold text-white">Rs {{ number_format($payment->amount, 2) }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Payment Method</label>
                <p class="mt-1 text-sm text-white">{{ ucfirst($payment->payment_method) }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Status</label>
                <span class="mt-1 px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $payment->status === 'paid' ? 'bg-green-900/30 text-green-300 border border-green-600' : 'bg-[#F5A623]/20 text-[#F5A623] border border-[#F5A623]' }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Payment Date</label>
                <p class="mt-1 text-sm text-white">{{ $payment->payment_date->format('M d, Y') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#9CA3AF]">Membership Plan</label>
                <p class="mt-1 text-sm text-white">{{ $payment->membership->plan->name }}</p>
            </div>
        </div>
        <div class="mt-6">
            <a href="{{ route('member.payments.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">Back</a>
        </div>
    </div>
</div>
@endsection
