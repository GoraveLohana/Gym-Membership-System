@extends('layouts.app')

@section('title', 'Member Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#0B0B0B] py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-[#1A1A1A] p-8 rounded-xl shadow-2xl border border-[#2A2A2A]">
        <div class="text-center">
            <div class="inline-flex items-center justify-center mb-6">
                <div class="w-10 h-10 bg-[#F5A623] rounded-full mr-3 flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#0B0B0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <span class="text-2xl font-bold text-[#F5A623]">FitHive</span>
            </div>
            <h2 class="text-3xl font-extrabold text-white">
                Member Register
            </h2>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('member.register') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#CFCFCF]">Name</label>
                    <input id="name" name="name" type="text" required 
                        class="mt-1 appearance-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] sm:text-sm @error('name') border-red-600 @enderror" 
                        placeholder="Full Name" value="{{ old('name') }}">
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-[#CFCFCF]">Email</label>
                    <input id="email" name="email" type="email" required 
                        class="mt-1 appearance-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] sm:text-sm @error('email') border-red-600 @enderror" 
                        placeholder="Email address" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-[#CFCFCF]">Phone (Optional)</label>
                    <input id="phone" name="phone" type="text" 
                        class="mt-1 appearance-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] sm:text-sm @error('phone') border-red-600 @enderror" 
                        placeholder="Phone number" value="{{ old('phone') }}">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-[#CFCFCF]">Password</label>
                    <input id="password" name="password" type="password" required 
                        class="mt-1 appearance-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] sm:text-sm @error('password') border-red-600 @enderror" 
                        placeholder="Password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-[#CFCFCF]">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required 
                        class="mt-1 appearance-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] sm:text-sm" 
                        placeholder="Confirm Password">
                </div>
            </div>

            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @error('recaptcha')
                <p class="text-sm text-red-400">{{ $message }}</p>
            @enderror

            <div>
                <button type="submit" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-[#0B0B0B] bg-[#F5A623] hover:bg-[#FFB020] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F5A623] transition-all shadow-lg">
                    Register
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('member.login') }}" class="text-sm text-[#F5A623] hover:text-[#FFB020] transition-colors">
                    Already have an account? Login
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
