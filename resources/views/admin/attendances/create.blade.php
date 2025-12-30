@extends('layouts.app')

@section('title', 'Record Attendance')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Record Attendance</h1>
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <form action="{{ route('admin.attendances.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Member *</label>
                    <select name="user_id" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        <option value="">Select Member</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Date *</label>
                    <input type="date" name="date" required value="{{ old('date', date('Y-m-d')) }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                    @error('date')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Check In Time</label>
                    <input type="time" name="check_in_time" value="{{ old('check_in_time') }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                    @error('check_in_time')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Check Out Time</label>
                    <input type="time" name="check_out_time" value="{{ old('check_out_time') }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                    @error('check_out_time')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.attendances.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">Cancel</a>
                <button type="submit" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
