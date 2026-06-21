<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication') | EXLBAIEA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased">
<div class="min-h-screen grid lg:grid-cols-2">
    {{-- Left Panel --}}
    <div class="hidden lg:flex flex-col justify-between p-12 bg-[#0e2f44] text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-[#1a5276]/80 to-[#0e2f44] z-0"></div>
        <div class="relative z-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-yellow-400 rounded-full w-12 h-12 flex items-center justify-center">
                    <i class="fas fa-dove text-[#1a5276] text-xl"></i>
                </div>
                <div>
                    <div class="font-bold text-xl">EXLBAIEA</div>
                    <div class="text-xs text-gray-300">Exotic Birds & Animal Society</div>
                </div>
            </a>
        </div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-4 leading-tight">
                Join the Society of<br>
                <span class="text-yellow-400">Exotic Bird & Animal</span><br>
                Enthusiasts
            </h2>
            <p class="text-gray-300 text-sm leading-relaxed max-w-sm">
                Connect with fellow enthusiasts, stay updated with events, seminars, and society activities.
            </p>
            <div class="mt-8 flex items-center gap-6 text-sm">
                <div class="text-center">
                    <div class="text-2xl font-bold text-yellow-400">500+</div>
                    <div class="text-gray-400">Members</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-yellow-400">100+</div>
                    <div class="text-gray-400">Events</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-yellow-400">50+</div>
                    <div class="text-gray-400">Species</div>
                </div>
            </div>
        </div>
        <div class="relative z-10 text-gray-400 text-xs">
            &copy; {{ date('Y') }} EXLBAIEA. All rights reserved.
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="flex flex-col justify-center p-8 lg:p-16 bg-white">
        <div class="lg:hidden mb-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-[#1a5276] rounded-full w-10 h-10 flex items-center justify-center">
                    <i class="fas fa-dove text-yellow-400"></i>
                </div>
                <div class="font-bold text-[#1a5276]">EXLBAIEA</div>
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md text-sm">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>
</body>
</html>
