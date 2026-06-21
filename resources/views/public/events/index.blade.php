@extends('layouts.public')
@section('title', 'Events')

@section('content')

{{-- Page Header --}}
<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Events</h1>
        <p class="text-gray-300">Upcoming and past society events</p>
    </div>
</div>

{{-- Upcoming Events --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#0e2f44] mb-8 section-title">Upcoming Events</h2>
        @if($upcoming->isEmpty())
            <div class="text-center py-16 bg-gray-50 rounded-2xl text-gray-400">
                <i class="fas fa-calendar-times text-5xl mb-4 block"></i>
                <p>No upcoming events at the moment.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($upcoming as $event)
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
            <div class="mt-8">{{ $upcoming->links() }}</div>
        @endif
    </div>
</section>

{{-- Past Events --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#0e2f44] mb-8 section-title">Past Events</h2>
        @if($past->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <i class="fas fa-history text-4xl mb-3 block"></i>
                <p>No past events to display.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($past as $event)
                    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm group opacity-80 hover:opacity-100 transition">
                        @if($event->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->image))
                            <div class="h-48 overflow-hidden">
                                <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}"
                                     class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-500">
                            </div>
                        @else
                            <div class="h-48 bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                                <i class="fas fa-calendar-check text-white/30 text-5xl"></i>
                            </div>
                        @endif
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-2.5 py-1 rounded-full capitalize">{{ $event->status }}</span>
                                <span class="text-gray-400 text-xs">{{ $event->date->format('d M Y') }}</span>
                            </div>
                            <h3 class="font-bold text-gray-700 mb-2 line-clamp-2">{{ $event->title }}</h3>
                            @if($event->venue)
                                <p class="text-gray-400 text-xs flex items-center gap-1">
                                    <i class="fas fa-map-marker-alt"></i>{{ $event->venue }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $past->links() }}</div>
        @endif
    </div>
</section>

@endsection
