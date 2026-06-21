<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | EXLBAIEA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: true }">

<div class="flex h-screen overflow-hidden">
    {{-- Sidebar --}}
    <aside class="bg-[#0e2f44] text-white flex flex-col transition-all duration-300"
           :class="sidebarOpen ? 'w-64' : 'w-16'">
        {{-- Logo --}}
        <div class="flex items-center gap-3 p-4 border-b border-white/10 min-h-16">
            <div class="bg-yellow-400 rounded-full w-9 h-9 flex items-center justify-center shrink-0">
                <i class="fas fa-dove text-[#1a5276]"></i>
            </div>
            <span x-show="sidebarOpen" x-cloak class="font-bold text-sm truncate">EXLBAIEA Admin</span>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 space-y-0.5 px-2">
            @php
                $currentRoute = Route::currentRouteName();
                function sidebarLink($route, $icon, $label, $sidebarOpen = true) {
                    $active = request()->routeIs($route . '*');
                    $classes = $active
                        ? 'flex items-center gap-3 px-3 py-2.5 rounded-md bg-yellow-400/20 text-yellow-400 font-medium text-sm'
                        : 'flex items-center gap-3 px-3 py-2.5 rounded-md text-gray-300 hover:bg-white/10 hover:text-white text-sm transition';
                    return "<a href=\"" . route($route) . "\" class=\"{$classes}\">
                        <i class=\"fas fa-{$icon} w-4 shrink-0\"></i>
                        <span x-show=\"sidebarOpen\" x-cloak>{$label}</span>
                    </a>";
                }
            @endphp

            {!! sidebarLink('admin.dashboard', 'tachometer-alt', 'Dashboard') !!}

            <div x-data="{ open: {{ request()->routeIs('admin.members*') ? 'true' : 'false' }} }" class="space-y-0.5">
                <button @click="open=!open" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-md text-gray-300 hover:bg-white/10 hover:text-white text-sm transition">
                    <i class="fas fa-users w-4 shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="flex-1 text-left">Members</span>
                    <i x-show="sidebarOpen" x-cloak class="fas fa-chevron-down text-xs transition" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-collapse class="pl-4 space-y-0.5">
                    {!! sidebarLink('admin.members.index', 'list', 'All Members') !!}
                    {!! sidebarLink('admin.members.approvals', 'clock', 'Approval Queue') !!}
                    {!! sidebarLink('admin.members.approval-history', 'history', 'Approval History') !!}
                </div>
            </div>

            <div x-data="{ open: {{ request()->routeIs('admin.content*') || request()->routeIs('admin.events*') || request()->routeIs('admin.seminars*') || request()->routeIs('admin.notices*') || request()->routeIs('admin.gallery*') || request()->routeIs('admin.rules*') || request()->routeIs('admin.schedules*') || request()->routeIs('admin.pages*') || request()->routeIs('admin.menus*') || request()->routeIs('admin.banners*') || request()->routeIs('admin.messages*') ? 'true' : 'false' }} }" class="space-y-0.5">
                <button @click="open=!open" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-md text-gray-300 hover:bg-white/10 hover:text-white text-sm transition">
                    <i class="fas fa-folder-open w-4 shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="flex-1 text-left">Content</span>
                    <i x-show="sidebarOpen" x-cloak class="fas fa-chevron-down text-xs" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-collapse class="pl-4 space-y-0.5">
                    {!! sidebarLink('admin.pages.index', 'file-alt', 'Pages') !!}
                    {!! sidebarLink('admin.menus.index', 'bars', 'Menus') !!}
                    {!! sidebarLink('admin.banners.index', 'image', 'Banners') !!}
                    {!! sidebarLink('admin.messages.index', 'envelope', 'Messages') !!}
                    {!! sidebarLink('admin.events.index', 'calendar', 'Events') !!}
                    {!! sidebarLink('admin.seminars.index', 'chalkboard-teacher', 'Seminars') !!}
                    {!! sidebarLink('admin.notices.index', 'bell', 'Notices') !!}
                    {!! sidebarLink('admin.gallery.index', 'images', 'Gallery') !!}
                    {!! sidebarLink('admin.rules.index', 'book', 'Rules') !!}
                    {!! sidebarLink('admin.schedules.index', 'clock', 'Work Schedule') !!}
                </div>
            </div>

            <div x-data="{ open: {{ request()->routeIs('admin.finance*') ? 'true' : 'false' }} }" class="space-y-0.5">
                <button @click="open=!open" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-md text-gray-300 hover:bg-white/10 hover:text-white text-sm transition">
                    <i class="fas fa-dollar-sign w-4 shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="flex-1 text-left">Finance</span>
                    <i x-show="sidebarOpen" x-cloak class="fas fa-chevron-down text-xs" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-collapse class="pl-4 space-y-0.5">
                    {!! sidebarLink('admin.finance.income', 'arrow-up', 'Income') !!}
                    {!! sidebarLink('admin.finance.expense', 'arrow-down', 'Expense') !!}
                    {!! sidebarLink('admin.finance.reports', 'chart-bar', 'Reports') !!}
                </div>
            </div>

            <div x-data="{ open: {{ request()->routeIs('admin.settings*') ? 'true' : 'false' }} }" class="space-y-0.5">
                <button @click="open=!open" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-md text-gray-300 hover:bg-white/10 hover:text-white text-sm transition">
                    <i class="fas fa-cog w-4 shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="flex-1 text-left">Settings</span>
                    <i x-show="sidebarOpen" x-cloak class="fas fa-chevron-down text-xs" :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-collapse class="pl-4 space-y-0.5">
                    {!! sidebarLink('admin.settings.general', 'sliders-h', 'General Settings') !!}
                    {!! sidebarLink('admin.settings.approval', 'user-check', 'Approval Settings') !!}
                </div>
            </div>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="p-4 border-t border-white/10">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-gray-400 hover:text-white text-sm transition">
                <i class="fas fa-globe w-4 shrink-0"></i>
                <span x-show="sidebarOpen" x-cloak>View Website</span>
            </a>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Top Bar --}}
        <header class="bg-white shadow-sm border-b px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-md text-gray-500 hover:bg-gray-100">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <div x-data="{ open: false }" class="relative">
                    @php $authUser = auth()->user(); @endphp
                    <button @click="open=!open" class="w-9 h-9 rounded-full overflow-hidden border-2 border-[#1a5276]/30 flex items-center justify-center bg-[#1a5276] text-white text-sm font-bold">
                        @if($authUser->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($authUser->profile_photo))
                            <img src="{{ asset('storage/'.$authUser->profile_photo) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($authUser->name, 0, 1)) }}
                        @endif
                    </button>
                    <div x-show="open" x-cloak @click.away="open=false"
                         class="absolute right-0 top-full mt-1 w-44 bg-white border shadow-lg rounded-md py-1 z-50">
                        <a href="{{ route('admin.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-user mr-2"></i>Profile
                        </a>
                        <div class="border-t my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md flex items-center justify-between">
                    <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                    <button @click="show=false"><i class="fas fa-times text-green-600"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md flex items-center justify-between">
                    <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                    <button @click="show=false"><i class="fas fa-times text-red-600"></i></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
