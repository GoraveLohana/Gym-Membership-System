<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FitHive - Gym Membership System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B0B0B] min-h-screen">
    <div class="flex items-center justify-center min-h-screen">
        <div class="max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center mb-8">
                    <div class="w-10 h-10 bg-[#F5A623] rounded-full mr-3 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#0B0B0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-[#F5A623]">FitHive</span>
                </div>
            </div> 

            <!-- Portal Cards -->
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Admin Section -->
                <div class="bg-[#1A1A1A] rounded-xl shadow-2xl p-8 border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
                    <div class="text-center mb-6">
                        <div class="mx-auto w-16 h-16 bg-[#F5A623] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">Admin Portal</h2>
                        <p class="text-sm text-[#9CA3AF]">Manage members, plans, and payments</p>
                    </div>
                    <div class="space-y-3">
                        <a href="{{ route('admin.login') }}" class="block w-full bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-3 px-4 rounded-lg text-center transition-all shadow-lg">
                            Admin Login
                        </a>
                        <a href="{{ route('admin.register') }}" class="block w-full bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-3 px-4 rounded-lg text-center transition-all">
                            Admin Register
                        </a>
                    </div>
                </div>

                <!-- Member Section -->
                <div class="bg-[#1A1A1A] rounded-xl shadow-2xl p-8 border border-[#2A2A2A] hover:border-[#F5A623]/50 transition-all">
                    <div class="text-center mb-6">
                        <div class="mx-auto w-16 h-16 bg-[#F5A623] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-[#0B0B0B]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white mb-2">Member Portal</h2>
                        <p class="text-sm text-[#9CA3AF]">View your memberships and attendance</p>
                    </div>
                    <div class="space-y-3">
                        <a href="{{ route('member.login') }}" class="block w-full bg-[#F5A623] hover:bg-[#FFB020] text-[#0B0B0B] font-bold py-3 px-4 rounded-lg text-center transition-all shadow-lg">
                            Member Login
                        </a>
                        <a href="{{ route('member.register') }}" class="block w-full bg-[#1F1F1F] hover:bg-[#2A2A2A] border border-[#2A2A2A] hover:border-[#F5A623] text-white font-bold py-3 px-4 rounded-lg text-center transition-all">
                            Member Register
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center">
                <p class="text-[#9CA3AF] text-sm">© {{ date('Y') }} FitHive. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
