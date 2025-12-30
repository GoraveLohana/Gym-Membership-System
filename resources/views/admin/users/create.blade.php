@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-[#F5A623] mb-6">Create User</h1>
    <div class="bg-[#1A1A1A] shadow-xl rounded-lg p-6 border border-[#2A2A2A]">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Name *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('name') border-red-600 @enderror">
                    @error('name')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Email *</label>
                    <input type="email" name="email" required value="{{ old('email') }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('email') border-red-600 @enderror">
                    @error('email')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Password *</label>
                    <input type="password" name="password" required 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2 @error('password') border-red-600 @enderror">
                    @error('password')<p class="mt-1 text-sm text-red-400">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Role *</label>
                    <select name="role" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>Member</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" 
                        class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#CFCFCF]">Status *</label>
                    <select name="status" required class="mt-1 block w-full rounded-lg border border-[#2A2A2A] bg-[#1F1F1F] text-white shadow-sm focus:border-[#F5A623] focus:ring-2 focus:ring-[#F5A623] px-4 py-2">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" class="bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] text-white font-bold py-2 px-4 rounded-lg transition-all">Cancel</a>
                <button type="submit" class="bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-2 px-4 rounded-lg transition-all shadow-lg">Create</button>
            </div>
        </form>
    </div>
</div>
@endsection
