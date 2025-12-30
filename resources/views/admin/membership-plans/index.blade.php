@extends('layouts.app')

@section('title', 'Membership Plans')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#F5A623]">Membership Plans</h1>
        <a href="{{ route('admin.membership-plans.create') }}" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">
            Create Plan
        </a>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.membership-plans.index') }}" class="mb-6">
        <div class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Search plans..." 
                class="flex-1 rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <button type="submit" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-2 px-4 rounded-lg transition-all">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.membership-plans.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">
                    Clear
                </a>
            @endif
        </div>
    </form>

    <!-- Plans Table -->
    <div class="bg-[#1A1A1A] shadow-xl overflow-hidden rounded-lg border border-[#2A2A2A]">
        <table class="min-w-full divide-y divide-[#2A2A2A]">
            <thead class="bg-[#1F1F1F]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Duration</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                @forelse($plans as $plan)
                    <tr class="hover:bg-[#1F1F1F] transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $plan->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ $plan->duration_months }} months</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white font-semibold">Rs {{ number_format($plan->price, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-[#9CA3AF]">{{ Str::limit($plan->description, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.membership-plans.edit', $plan) }}" class="text-[#F5A623] hover:text-[#FFB020] mr-3 transition-colors">Edit</a>
                            <form action="{{ route('admin.membership-plans.destroy', $plan) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No plans found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $plans->links() }}
    </div>
</div>
@endsection
