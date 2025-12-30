@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#F5A623]">Attendance</h1>
        <a href="{{ route('admin.attendances.create') }}" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">
            Record Attendance
        </a>
    </div>

    <form method="GET" action="{{ route('admin.attendances.index') }}" class="mb-6">
        <div class="flex gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." 
                class="flex-1 rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <input type="date" name="date" value="{{ request('date') }}" 
                class="rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
            <button type="submit" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-2 px-4 rounded-lg transition-all">Search</button>
        </div>
    </form>

    <div class="bg-[#1A1A1A] shadow-xl overflow-hidden rounded-lg border border-[#2A2A2A]">
        <table class="min-w-full divide-y divide-[#2A2A2A]">
            <thead class="bg-[#1F1F1F]">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Check In</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Check Out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-[#9CA3AF] uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-[#1A1A1A] divide-y divide-[#2A2A2A]">
                @forelse($attendances as $attendance)
                    <tr class="hover:bg-[#1F1F1F] transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $attendance->user->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">{{ $attendance->date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">
                            {{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('h:i A') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-[#CFCFCF]">
                            {{ $attendance->check_out_time ? \Carbon\Carbon::parse($attendance->check_out_time)->format('h:i A') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.attendances.edit', $attendance) }}" class="text-[#F5A623] hover:text-[#FFB020] mr-3 transition-colors">Edit</a>
                            <form action="{{ route('admin.attendances.destroy', $attendance) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center text-sm text-[#9CA3AF]">No attendance records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $attendances->links() }}</div>
</div>
@endsection
