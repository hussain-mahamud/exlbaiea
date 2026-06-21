<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Exotic Birds & Animal Import Export Society') | EXLBAIEA</title>
    <meta name="description" content="@yield('meta_description', 'Official website of the Exotic Birds and Animal Import Export Society')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        [x-cloak] { display: none !important; }
        .hero-gradient { background: linear-gradient(135deg, #1a5276 0%, #154360 50%, #0e2f44 100%); }
        .section-title::after { content: ''; display: block; width: 60px; height: 4px; background: #d4ac0d; margin-top: 12px; }
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">

    {{-- Top Bar --}}
    <div class="bg-[#0e2f44] text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                @php $contact = \App\Models\Setting::getValue('contact_phone', '+880-1234-567890'); @endphp
                <span><i class="fas fa-phone mr-1 text-yellow-400"></i>{{ $contact }}</span>
                @php $email = \App\Models\Setting::getValue('contact_email', 'info@exlbaiea.org'); @endphp
                <span><i class="fas fa-envelope mr-1 text-yellow-400"></i>{{ $email }}</span>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $fb = \App\Models\Setting::getValue('social_facebook');
                    $tw = \App\Models\Setting::getValue('social_twitter');
                    $yt = \App\Models\Setting::getValue('social_youtube');
                @endphp
                @if($fb)<a href="{{ $fb }}" target="_blank" class="hover:text-yellow-400"><i class="fab fa-facebook"></i></a>@endif
                @if($tw)<a href="{{ $tw }}" target="_blank" class="hover:text-yellow-400"><i class="fab fa-twitter"></i></a>@endif
                @if($yt)<a href="{{ $yt }}" target="_blank" class="hover:text-yellow-400"><i class="fab fa-youtube"></i></a>@endif
            </div>
        </div>
    </div>

    {{-- Main Header --}}
    <header class="bg-white shadow-md sticky top-0 z-50" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    @php $logo = \App\Models\Setting::getValue('site_logo'); @endphp
                    @if($logo)
                        <img src="{{ Storage::url($logo) }}" alt="EXLBAIEA" class="h-14 w-auto">
                    @else
                        <div class="bg-[#1a5276] rounded-full w-14 h-14 flex items-center justify-center">
                            <i class="fas fa-dove text-yellow-400 text-2xl"></i>
                        </div>
                    @endif
                    <div>
                        <div class="font-bold text-[#1a5276] text-lg leading-tight">EXLBAIEA</div>
                        <div class="text-xs text-gray-500 leading-tight">Exotic Birds & Animal Society</div>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden lg:flex items-center gap-1">
                    @php
                        $menus = \App\Models\Menu::active()->orderBy('sort_order')->get();
                    @endphp
                    @foreach($menus as $menu)
                        @if($menu->children->isEmpty())
                            <a href="{{ $menu->url }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-[#1a5276] hover:bg-blue-50 rounded-md transition">
                                {{ $menu->label }}
                            </a>
                        @else
                            <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                                <button class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-[#1a5276] flex items-center gap-1">
                                    {{ $menu->label }} <i class="fas fa-chevron-down text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak x-transition
                                     class="absolute top-full left-0 w-48 bg-white shadow-lg rounded-md border py-1 z-50">
                                    @foreach($menu->children as $child)
                                        <a href="{{ $child->url }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50 hover:text-[#1a5276]">
                                            {{ $child->label }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>

                {{-- CTA Buttons --}}
                <div class="hidden lg:flex items-center gap-2">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                           class="px-4 py-2 text-sm font-medium text-[#1a5276] border border-[#1a5276] rounded-md hover:bg-blue-50 transition">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-[#1a5276] border border-[#1a5276] rounded-md hover:bg-blue-50 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-[#d4ac0d] rounded-md hover:bg-[#b7950b] transition">
                            Join Society
                        </a>
                    @endauth
                </div>

                {{-- Mobile Toggle --}}
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            {{-- Mobile Nav --}}
            <div x-show="mobileOpen" x-cloak x-collapse class="lg:hidden pb-4 border-t">
                @foreach($menus as $menu)
                    <a href="{{ $menu->url }}" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-[#1a5276] border-b">
                        {{ $menu->label }}
                    </a>
                    @foreach($menu->children as $child)
                        <a href="{{ $child->url }}" class="block pl-8 px-4 py-2 text-sm text-gray-500 hover:bg-blue-50 hover:text-[#1a5276] border-b bg-gray-50">
                            {{ $child->label }}
                        </a>
                    @endforeach
                @endforeach
                <div class="flex gap-2 px-4 pt-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                           class="flex-1 text-center px-4 py-2 text-sm font-medium text-[#1a5276] border border-[#1a5276] rounded-md">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium text-[#1a5276] border border-[#1a5276] rounded-md">Login</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium text-white bg-[#d4ac0d] rounded-md">Join Society</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button @click="show=false"><i class="fas fa-times"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
             class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <button @click="show=false"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0e2f44] text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- About --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-yellow-400 rounded-full w-10 h-10 flex items-center justify-center">
                            <i class="fas fa-dove text-[#1a5276] text-lg"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">EXLBAIEA</div>
                            <div class="text-xs text-gray-400">Since 2000</div>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Exotic Birds and Animal Import Export Society — promoting ethical trade and conservation.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="font-semibold text-yellow-400 mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('public.events') }}" class="hover:text-white transition">Events</a></li>
                        <li><a href="{{ route('public.notices') }}" class="hover:text-white transition">Notices</a></li>
                        <li><a href="{{ route('public.gallery') }}" class="hover:text-white transition">Gallery</a></li>
                        <li><a href="{{ route('public.rules') }}" class="hover:text-white transition">Rules</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Join Society</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="font-semibold text-yellow-400 mb-4">Contact Us</h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        @php $address = \App\Models\Setting::getValue('contact_address', 'Dhaka, Bangladesh'); @endphp
                        <li class="flex gap-2"><i class="fas fa-map-marker-alt text-yellow-400 mt-0.5 w-4 shrink-0"></i><span>{{ $address }}</span></li>
                        <li class="flex gap-2"><i class="fas fa-phone text-yellow-400 w-4 shrink-0"></i><span>{{ \App\Models\Setting::getValue('contact_phone', '+880-1234-567890') }}</span></li>
                        <li class="flex gap-2"><i class="fas fa-envelope text-yellow-400 w-4 shrink-0"></i><span>{{ \App\Models\Setting::getValue('contact_email', 'info@exlbaiea.org') }}</span></li>
                    </ul>
                </div>

                {{-- Social --}}
                <div>
                    <h3 class="font-semibold text-yellow-400 mb-4">Follow Us</h3>
                    <div class="flex gap-3">
                        @if(\App\Models\Setting::getValue('social_facebook'))
                            <a href="{{ \App\Models\Setting::getValue('social_facebook') }}" target="_blank"
                               class="w-10 h-10 bg-blue-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::getValue('social_twitter'))
                            <a href="{{ \App\Models\Setting::getValue('social_twitter') }}" target="_blank"
                               class="w-10 h-10 bg-sky-500 rounded-full flex items-center justify-center hover:bg-sky-400 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                        @endif
                        @if(\App\Models\Setting::getValue('social_youtube'))
                            <a href="{{ \App\Models\Setting::getValue('social_youtube') }}" target="_blank"
                               class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-500 transition">
                                <i class="fab fa-youtube"></i>
                            </a>
                        @endif
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('register') }}"
                           class="inline-block px-5 py-2.5 bg-yellow-400 text-[#0e2f44] font-semibold text-sm rounded-full hover:bg-yellow-300 transition">
                            Become a Member
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-4">
            <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} Exotic Birds and Animal Import Export Society (EXLBAIEA). All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
