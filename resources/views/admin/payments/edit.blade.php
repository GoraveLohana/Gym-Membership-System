@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Edit Payment</h1>
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <form action="{{ route('admin.payments.update', $payment) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Membership *</label>
                    <select name="membership_id" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        @foreach($memberships as $membership)
                            <option value="{{ $membership->id }}" {{ $payment->membership_id == $membership->id ? 'selected' : '' }}>
                                {{ $membership->user->name }} - {{ $membership->plan->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Amount *</label>
                    <input type="number" name="amount" required step="0.01" min="0" value="{{ old('amount', $payment->amount) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Payment Method *</label>
                    <select name="payment_method" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="card" {{ $payment->payment_method == 'card' ? 'selected' : '' }}>Card</option>
                        <option value="online" {{ $payment->payment_method == 'online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Status *</label>
                    <select name="status" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Payment Date *</label>
                    <input type="date" name="payment_date" required value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.payments.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">Cancel</a>
                <button type="submit" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
