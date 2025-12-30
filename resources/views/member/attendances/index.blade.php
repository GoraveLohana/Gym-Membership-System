@extends('layouts.app')

@section('title', 'My Attendance')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">My Attendance</h1>

    <form method="GET" action="{{ route('member.attendances.index') }}" class="mb-6">
        <div class="flex gap-4">
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                class="rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                class="rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <button type="submit" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-2 px-4 rounded-lg transition-all">Filter</button>
        </div>
    </form>

    <div class="bg-[#1A1A1A] shadow-xl overflow-hidden rounded-lg border border-[#2A2A2A]">
        <table class="min-w-full divide-y divide-[#2A2A2A]">
            <thead class="bg-[#1F1F1F]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Check In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Check Out</th>
                </tr>
            </thead>
            <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                @forelse($attendances as $attendance)
                    <tr class="hover:bg-[#1F1F1F] transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $attendance->date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">
                            {{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">
                            {{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No attendance records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $attendances->links() }}</div>
</div>
@endsection
