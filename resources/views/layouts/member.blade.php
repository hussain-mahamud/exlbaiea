<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Member Portal') | EXLBAIEA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased bg-gray-50">

<div class="min-h-screen flex flex-col">
    <header class="bg-[#0e2f44] text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-yellow-400 rounded-full w-9 h-9 flex items-center justify-center">
                    <i class="fas fa-dove text-[#1a5276]"></i>
                </div>
                <div>
                    <div class="font-bold text-sm">EXLBAIEA</div>
                    <div class="text-xs text-gray-300">Member Portal</div>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('member.dashboard') }}" class="px-3 py-2 text-sm rounded-md hover:bg-white/10 transition {{ request()->routeIs('member.dashboard') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-home mr-1"></i>Dashboard
                </a>
                <a href="{{ route('member.profile') }}" class="px-3 py-2 text-sm rounded-md hover:bg-white/10 transition {{ request()->routeIs('member.profile*') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-user mr-1"></i>Profile
                </a>
                <a href="{{ route('member.payments') }}" class="px-3 py-2 text-sm rounded-md hover:bg-white/10 transition {{ request()->routeIs('member.payments*') ? 'bg-white/20' : '' }}">
                    <i class="fas fa-credit-card mr-1"></i>Payments
                </a>
            </nav>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-300 hidden md:block">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-red-300 hover:text-red-200 px-3 py-1.5 rounded border border-red-400/30 hover:bg-red-500/20 transition">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 py-8">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md flex items-center justify-between">
                <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                <button @click="show=false"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show"
                 class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md flex items-center justify-between">
                <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                <button @click="show=false"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="bg-[#0e2f44] text-gray-400 text-center text-xs py-4">
        &copy; {{ date('Y') }} EXLBAIEA. All rights reserved.
    </footer>
</div>

</body>
</html>
