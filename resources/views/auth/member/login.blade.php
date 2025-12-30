@extends('layouts.app')

@section('title', 'Member Login')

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
                Member Login
            </h2>
        </div>
        <form class="mt-8 space-y-6" action="{{ route('member.login') }}" method="POST">
            @csrf
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                        class="appearance-none rounded-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-t-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] focus:z-10 sm:text-sm @error('email') border-red-600 @enderror" 
                        placeholder="Email address" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                        class="appearance-none rounded-none relative block w-full px-3 py-3 border border-[#2A2A2A] bg-[#1F1F1F] text-white placeholder-[#9CA3AF] rounded-b-md focus:outline-none focus:ring-2 focus:ring-[#F5A623] focus:border-[#F5A623] focus:z-10 sm:text-sm @error('password') border-red-600 @enderror" 
                        placeholder="Password">
                    @error('password')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" 
                        class="h-4 w-4 text-[#F5A623] focus:ring-[#F5A623] border-[#2A2A2A] rounded bg-[#1F1F1F]">
                    <label for="remember" class="ml-2 block text-sm text-[#CFCFCF]">
                        Remember me
                    </label>
                </div>
            </div>

            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
            @error('recaptcha')
                <p class="text-sm text-red-400">{{ $message }}</p>
            @enderror

            <div>
                <button type="submit" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-[#0B0B0B] bg-[#F5A623] hover:bg-[#FFB020] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#F5A623] transition-all shadow-lg">
                    Member Login
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('member.register') }}" class="text-sm text-[#F5A623] hover:text-[#FFB020] transition-colors">
                    Don't have an account? Register
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
