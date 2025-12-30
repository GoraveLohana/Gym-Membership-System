<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FitHive - Gym Membership System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        :root {
            --fit-black: #0B0B0B;
            --fit-charcoal: #111111;
            --fit-card: #1A1A1A;
            --fit-card-hover: #1F1F1F;
            --fit-amber: #F5A623;
            --fit-amber-hover: #FFB020;
            --fit-text-primary: #FFFFFF;
            --fit-text-secondary: #CFCFCF;
            --fit-text-muted: #9CA3AF;
        }
    </style>
</head>
<body class="bg-[#0B0B0B] min-h-screen">
    @auth
        <nav class="bg-[#111111] sticky top-0 z-50 shadow-lg border-b border-[#1A1A1A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'member.dashboard') }}" class="flex items-center text-2xl font-bold text-[#F5A623]">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                FitHive
                            </a>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="border-[#F5A623] text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Dashboard</a>
                                <a href="{{ route('admin.users.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Users</a>
                                <a href="{{ route('admin.membership-plans.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Plans</a>
                                <a href="{{ route('admin.memberships.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Memberships</a>
                                <a href="{{ route('admin.payments.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Payments</a>
                                <a href="{{ route('admin.attendances.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Attendance</a>
                            @else
                                <a href="{{ route('member.dashboard') }}" class="border-[#F5A623] text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">Dashboard</a>
                                <a href="{{ route('member.memberships.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Memberships</a>
                                <a href="{{ route('member.payments.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Payments</a>
                                <a href="{{ route('member.attendances.index') }}" class="border-transparent text-[#CFCFCF] hover:border-[#F5A623] hover:text-[#F5A623] inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Attendance</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center">
                        <span class="text-[#CFCFCF] mr-4">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-[#1A1A1A] hover:bg-[#1F1F1F] border border-[#F5A623] text-[#F5A623] font-bold py-2 px-4 rounded-lg transition-all">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <main class="py-6">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-green-900/30 border border-green-600 text-green-300 px-4 py-3 rounded-lg" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-red-900/30 border border-red-600 text-red-300 px-4 py-3 rounded-lg" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
                <div class="bg-red-900/30 border border-red-600 text-red-300 px-4 py-3 rounded-lg" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
