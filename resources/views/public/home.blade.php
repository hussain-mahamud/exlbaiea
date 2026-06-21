@extends('layouts.public')
@section('title', 'Home')

@section('content')

{{-- ============================= HERO BANNER ============================= --}}
<section class="relative overflow-hidden" x-data="{ current: 0, total: {{ count($banners) ?: 1 }} }" x-init="setInterval(() => current = (current + 1) % total, 5000)">
    @if($banners->count())
        @foreach($banners as $i => $banner)
            <div x-show="current === {{ $i }}" x-transition:enter="transition duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 class="hero-gradient min-h-[580px] flex items-center relative" style="display:{{ $i === 0 ? 'flex' : 'none' }}">
                @if($banner->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($banner->image))
                    <div class="absolute inset-0 bg-cover bg-center opacity-25"
                         style="background-image: url('{{ asset('storage/' . $banner->image) }}')"></div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-[#0e2f44]/90 to-[#1a5276]/60"></div>
                <div class="relative z-10 max-w-7xl mx-auto px-4 py-20">
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center gap-2 bg-yellow-400/20 text-yellow-300 text-xs font-semibold px-4 py-1.5 rounded-full mb-6 border border-yellow-400/30">
                            <i class="fas fa-dove"></i> EXLBAIEA Official
                        </div>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-4">
                            {!! nl2br(e($banner->title)) !!}
                        </h1>
                        @if($banner->subtitle)
                            <p class="text-lg text-gray-200 mb-8 max-w-xl">{{ $banner->subtitle }}</p>
                        @endif
                        <div class="flex flex-wrap gap-3">
                            @if($banner->button_url)
                                <a href="{{ $banner->button_url }}"
                                   class="px-8 py-3 bg-yellow-400 text-[#0e2f44] font-bold rounded-full hover:bg-yellow-300 transition text-sm">
                                    {{ $banner->button_text ?? 'Learn More' }}
                                </a>
                            @endif
                            <a href="{{ route('public.about') }}"
                               class="px-8 py-3 bg-white/15 text-white font-semibold rounded-full hover:bg-white/25 transition text-sm border border-white/30">
                                About Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="hero-gradient min-h-[580px] flex items-center">
            <div class="max-w-7xl mx-auto px-4 py-20 text-center">
                <div class="inline-flex items-center gap-2 bg-yellow-400/20 text-yellow-300 text-xs font-semibold px-4 py-1.5 rounded-full mb-6 border border-yellow-400/30">
                    <i class="fas fa-dove"></i> EXLBAIEA Official
                </div>
                <h1 class="text-5xl font-extrabold text-white mb-4">Exotic Birds &amp; Animal<br>Import Export Society</h1>
                <p class="text-lg text-gray-200 mb-8 max-w-xl mx-auto">Promoting ethical trade and conservation of exotic birds and animals since 2000.</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-yellow-400 text-[#0e2f44] font-bold rounded-full hover:bg-yellow-300 transition">Join Society</a>
                    <a href="{{ route('public.about') }}" class="px-8 py-3 bg-white/15 text-white font-semibold rounded-full hover:bg-white/25 transition border border-white/30">About Us</a>
                </div>
            </div>
        </div>
    @endif

    {{-- Dot indicators --}}
    @if($banners->count() > 1)
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-20">
            @foreach($banners as $i => $banner)
                <button @click="current={{ $i }}" :class="current === {{ $i }} ? 'bg-yellow-400 w-6' : 'bg-white/50 w-2'"
                        class="h-2 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>
    @endif
</section>

{{-- ============================= STATS BAR ============================= --}}
<section class="bg-[#1a5276] text-white py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @php
                $stats = [
                    ['icon' => 'users', 'value' => \App\Models\User::where('status','active')->where('role','member')->count() ?: '500+', 'label' => 'Active Members'],
                    ['icon' => 'calendar', 'value' => \App\Models\Event::count() ?: '100+', 'label' => 'Events Held'],
                    ['icon' => 'chalkboard-teacher', 'value' => \App\Models\Seminar::count() ?: '50+', 'label' => 'Seminars'],
                    ['icon' => 'dove', 'value' => '200+', 'label' => 'Species Listed'],
                ];
            @endphp
            @foreach($stats as $stat)
                <div class="flex flex-col items-center gap-2">
                    <div class="w-12 h-12 bg-yellow-400/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-{{ $stat['icon'] }} text-yellow-400 text-xl"></i>
                    </div>
                    <div class="text-2xl font-extrabold">{{ $stat['value'] }}</div>
                    <div class="text-sm text-gray-300">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================= ABOUT SOCIETY ============================= --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-3">Who We Are</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-[#0e2f44] mb-6 section-title">About Our Society</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    {{ \App\Models\Setting::getValue('about_history', 'Founded in 2000, EXLBAIEA has been at the forefront of promoting ethical bird and animal trade while supporting conservation efforts across the region.') }}
                </p>
                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div class="bg-blue-50 p-4 rounded-xl">
                        <div class="text-[#1a5276] mb-2"><i class="fas fa-bullseye text-xl"></i></div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm mb-1">Mission</h4>
                        <p class="text-gray-600 text-xs">{{ \App\Models\Setting::getValue('about_mission', 'Promote ethical and legal trade while supporting wildlife conservation.') }}</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded-xl">
                        <div class="text-yellow-600 mb-2"><i class="fas fa-eye text-xl"></i></div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm mb-1">Vision</h4>
                        <p class="text-gray-600 text-xs">{{ \App\Models\Setting::getValue('about_vision', 'A world where exotic trade coexists with conservation.') }}</p>
                    </div>
                </div>
                <a href="{{ route('public.about') }}" class="inline-flex items-center gap-2 mt-6 text-[#1a5276] font-semibold text-sm hover:gap-3 transition-all">
                    Read Full Story <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-[#1a5276] to-[#0e2f44] rounded-2xl p-8 text-white">
                    <h3 class="text-lg font-bold mb-4 text-yellow-400">Our Objectives</h3>
                    @php $objectives = explode("\n", \App\Models\Setting::getValue('about_objectives', "Facilitate legal trade\nSupport conservation\nEducate members\nAdvocate for animal welfare")); @endphp
                    <ul class="space-y-3">
                        @foreach($objectives as $obj)
                            @if(trim($obj))
                                <li class="flex items-start gap-3 text-sm">
                                    <i class="fas fa-check-circle text-yellow-400 mt-0.5 shrink-0"></i>
                                    <span>{{ trim($obj) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================= PRESIDENT & SECRETARY MESSAGE ============================= --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Leadership</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#0e2f44] section-title inline-block">Message from Leadership</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            {{-- President --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 card-hover">
                <div class="flex items-center gap-4 mb-6">
                    @php $presidentPhoto = \App\Models\Setting::getValue('president_photo'); @endphp
                    @if($presidentPhoto)
                        <img src="{{ asset('storage/'.$presidentPhoto) }}" alt="President" class="w-16 h-16 rounded-full object-cover border-2 border-[#1a5276]">
                    @else
                        <div class="w-16 h-16 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-xl font-bold">P</div>
                    @endif
                    <div>
                        <h3 class="font-bold text-[#0e2f44]">{{ \App\Models\Setting::getValue('president_name', 'Dr. Ahmed Rahman') }}</h3>
                        <p class="text-sm text-gray-500">{{ \App\Models\Setting::getValue('president_designation', 'President, EXLBAIEA') }}</p>
                        <div class="flex gap-1 mt-1">
                            @for($i=0;$i<5;$i++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <i class="fas fa-quote-left text-4xl text-[#1a5276]/10 absolute -top-2 -left-2"></i>
                    <p class="text-gray-600 text-sm leading-relaxed pl-6 italic">
                        {{ \App\Models\Setting::getValue('president_message', 'On behalf of EXLBAIEA, I welcome all members and enthusiasts. Our society stands committed to promoting ethical practices in the import and export of exotic birds and animals while ensuring their welfare and conservation.') }}
                    </p>
                </div>
            </div>
            {{-- Secretary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 card-hover">
                <div class="flex items-center gap-4 mb-6">
                    @php $secPhoto = \App\Models\Setting::getValue('secretary_photo'); @endphp
                    @if($secPhoto)
                        <img src="{{ asset('storage/'.$secPhoto) }}" alt="Secretary" class="w-16 h-16 rounded-full object-cover border-2 border-yellow-400">
                    @else
                        <div class="w-16 h-16 bg-yellow-400 rounded-full flex items-center justify-center text-[#0e2f44] text-xl font-bold">S</div>
                    @endif
                    <div>
                        <h3 class="font-bold text-[#0e2f44]">{{ \App\Models\Setting::getValue('secretary_name', 'Mrs. Fatima Begum') }}</h3>
                        <p class="text-sm text-gray-500">{{ \App\Models\Setting::getValue('secretary_designation', 'Secretary General, EXLBAIEA') }}</p>
                        <div class="flex gap-1 mt-1">
                            @for($i=0;$i<5;$i++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <i class="fas fa-quote-left text-4xl text-yellow-400/20 absolute -top-2 -left-2"></i>
                    <p class="text-gray-600 text-sm leading-relaxed pl-6 italic">
                        {{ \App\Models\Setting::getValue('secretary_message', 'As Secretary General, I am proud to serve a society that champions both ethical trade and animal welfare. Together we can build a sustainable future for exotic wildlife.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================= UPCOMING EVENTS ============================= --}}
@if($events->count())
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">What's Happening</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title">Upcoming Events</h2>
            </div>
            <a href="{{ route('public.events') }}" class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm card-hover group">
                    @if($event->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->image))
                        <div class="h-48 overflow-hidden">
                            <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        </div>
                    @else
                        <div class="h-48 bg-gradient-to-br from-[#1a5276] to-[#0e2f44] flex items-center justify-center">
                            <i class="fas fa-calendar-star text-white/30 text-5xl"></i>
                        </div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Upcoming</span>
                            <span class="text-gray-400 text-xs">{{ $event->date->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-bold text-[#0e2f44] mb-2 line-clamp-2">{{ $event->title }}</h3>
                        @if($event->venue)
                            <p class="text-gray-500 text-xs flex items-center gap-1 mb-3">
                                <i class="fas fa-map-marker-alt text-[#1a5276]"></i>{{ $event->venue }}
                            </p>
                        @endif
                        <a href="{{ route('public.events.show', $event) }}"
                           class="inline-flex items-center gap-1 text-[#1a5276] text-sm font-semibold hover:gap-2 transition-all">
                            Learn More <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================= UPCOMING SEMINARS ============================= --}}
@if($seminars->count())
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Knowledge Sharing</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title">Upcoming Seminars</h2>
            </div>
            <a href="{{ route('public.seminars') }}" class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($seminars as $seminar)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover">
                    <div class="flex items-start gap-4">
                        <div class="bg-[#1a5276]/10 rounded-xl p-3 shrink-0">
                            <i class="fas fa-chalkboard-teacher text-[#1a5276] text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-[#0e2f44] mb-1 line-clamp-2">{{ $seminar->title }}</h3>
                            @if($seminar->speaker)
                                <p class="text-xs text-gray-500 mb-2"><i class="fas fa-user-tie mr-1 text-[#1a5276]"></i>{{ $seminar->speaker }}</p>
                            @endif
                            <div class="flex items-center gap-3 text-xs text-gray-400">
                                <span><i class="fas fa-calendar mr-1"></i>{{ $seminar->date->format('d M Y') }}</span>
                                @if($seminar->venue)<span><i class="fas fa-map-marker-alt mr-1"></i>{{ $seminar->venue }}</span>@endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================= LATEST NOTICES ============================= --}}
@if($notices->count())
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Announcements</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title">Latest Notices</h2>
            </div>
            <a href="{{ route('public.notices') }}" class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="space-y-3">
            @foreach($notices as $notice)
                <div class="flex items-start gap-4 p-5 bg-gray-50 hover:bg-blue-50 rounded-xl border border-gray-100 hover:border-[#1a5276]/20 transition group">
                    <div class="bg-[#1a5276] rounded-lg p-2.5 shrink-0 text-white">
                        <i class="fas fa-bell text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-[#0e2f44] group-hover:text-[#1a5276] transition text-sm">{{ $notice->title }}</h4>
                        <p class="text-gray-500 text-xs mt-0.5 line-clamp-1">{{ strip_tags($notice->description) }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-xs text-gray-400">{{ $notice->publish_date->format('d M Y') }}</span>
                        @if($notice->attachment)
                            <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank"
                               class="block text-xs text-[#1a5276] mt-1"><i class="fas fa-download mr-1"></i>Download</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================= RULES HIGHLIGHTS ============================= --}}
@if($rules->count())
<section class="py-20 bg-[#0e2f44] text-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-400 text-sm font-semibold uppercase tracking-widest mb-2">Guidelines</p>
            <h2 class="text-3xl font-extrabold text-white section-title inline-block after:bg-yellow-400">Rules & Regulations</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($rules as $i => $rule)
                <div class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/10 transition">
                    <div class="w-10 h-10 bg-yellow-400/20 rounded-lg flex items-center justify-center mb-3">
                        <span class="text-yellow-400 font-bold">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h4 class="font-semibold text-white mb-2 text-sm">{{ $rule->title }}</h4>
                    @if($rule->content)
                        <p class="text-gray-400 text-xs line-clamp-3">{{ strip_tags($rule->content) }}</p>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('public.rules') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-yellow-400 text-[#0e2f44] font-bold text-sm rounded-full hover:bg-yellow-300 transition">
                View All Rules <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ============================= WORK SCHEDULE ============================= --}}
@if($schedules->count())
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Calendar</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title">Activity Schedule</h2>
            </div>
            <a href="{{ route('public.schedule') }}" class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                Full Schedule <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <thead class="bg-[#1a5276] text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold">Location</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold">Responsible</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($schedules as $schedule)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-[#0e2f44]">{{ $schedule->activity_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->date->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') : '-' }}
                                @if($schedule->end_time) - {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }} @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->location ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->responsible_person ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

{{-- ============================= GALLERY PREVIEW ============================= --}}
@if($albums->count())
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Visual Stories</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title">Photo Gallery</h2>
            </div>
            <a href="{{ route('public.gallery') }}" class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                View All Albums <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($albums as $album)
                <a href="{{ route('public.gallery.show', $album) }}"
                   class="relative group overflow-hidden rounded-2xl aspect-square block">
                    @if($album->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($album->cover_image))
                        <img src="{{ asset('storage/'.$album->cover_image) }}" alt="{{ $album->title }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#1a5276] to-[#0e2f44] flex items-center justify-center">
                            <i class="fas fa-images text-white/30 text-4xl"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h4 class="text-white font-semibold text-sm">{{ $album->title }}</h4>
                            @if($album->category)<p class="text-gray-300 text-xs">{{ $album->category }}</p>@endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================= MEMBERSHIP CTA ============================= --}}
<section class="py-20 bg-gradient-to-br from-yellow-400 to-yellow-300">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <div class="w-16 h-16 bg-[#0e2f44] rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-dove text-yellow-400 text-2xl"></i>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold text-[#0e2f44] mb-4">Become a Member Today</h2>
        <p class="text-[#1a5276] text-lg mb-8 max-w-2xl mx-auto">
            Join hundreds of passionate exotic bird and animal enthusiasts. Get access to exclusive events, seminars, and society resources.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            @guest
                <a href="{{ route('register') }}"
                   class="px-10 py-3.5 bg-[#0e2f44] text-white font-bold rounded-full hover:bg-[#1a5276] transition text-sm shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>Apply for Membership
                </a>
                <a href="{{ route('login') }}"
                   class="px-10 py-3.5 bg-white text-[#0e2f44] font-bold rounded-full hover:bg-gray-100 transition text-sm shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Member Login
                </a>
            @else
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                   class="px-10 py-3.5 bg-[#0e2f44] text-white font-bold rounded-full hover:bg-[#1a5276] transition text-sm shadow-lg">
                    <i class="fas fa-tachometer-alt mr-2"></i>Go to Dashboard
                </a>
            @endguest
        </div>
    </div>
</section>

{{-- ============================= CONTACT SECTION ============================= --}}
<section class="py-20 bg-white" id="contact">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Get In Touch</p>
            <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title inline-block">Contact Us</h2>
        </div>
        <div class="grid lg:grid-cols-5 gap-10">
            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-map-marker-alt text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Address</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_address', '123 Bird Street, Dhaka, Bangladesh') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-phone text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Phone</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_phone', '+880-1234-567890') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-envelope text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Email</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_email', 'info@exlbaiea.org') }}</p>
                    </div>
                </div>
            </div>
            {{-- Contact Form --}}
            <div class="lg:col-span-3 bg-gray-50 rounded-2xl p-8">
                <h3 class="font-bold text-[#0e2f44] mb-6">Send us a message</h3>
                <form action="{{ route('public.contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        </div>
                        <div>
                            <input type="text" name="phone" placeholder="Phone (optional)" value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        </div>
                        <div>
                            <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        </div>
                    </div>
                    <textarea name="message" rows="4" placeholder="Your message..." required
                              class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <button type="submit"
                            class="px-8 py-3 bg-[#1a5276] text-white font-semibold text-sm rounded-lg hover:bg-[#154360] transition">
                        <i class="fas fa-paper-plane mr-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
