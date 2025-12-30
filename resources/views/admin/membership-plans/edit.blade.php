@extends('layouts.app')

@section('title', 'Edit Membership Plan')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Edit Membership Plan</h1>

    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <form action="{{ route('admin.membership-plans.update', $membershipPlan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#CFCFCF]">Name *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $membershipPlan->name) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('name') border-red-600 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duration_months" class="block text-sm font-medium text-[#CFCFCF]">Duration (Months) *</label>
                    <input type="number" name="duration_months" id="duration_months" required min="1" value="{{ old('duration_months', $membershipPlan->duration_months) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('duration_months') border-red-600 @enderror">
                    @error('duration_months')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-[#CFCFCF]">Price *</label>
                    <input type="number" name="price" id="price" required step="0.01" min="0" value="{{ old('price', $membershipPlan->price) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('price') border-red-600 @enderror">
                    @error('price')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-[#CFCFCF]">Description</label>
                    <textarea name="description" id="description" rows="4" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('description') border-red-600 @enderror">{{ old('description', $membershipPlan->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.membership-plans.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">
                    Cancel
                </a>
                <button type="submit" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">
                    Update Plan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
