@extends('layouts.public')
@section('title', 'Seminars')

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Seminars</h1>
        <p class="text-gray-300">Knowledge sharing and educational sessions</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        @if($seminars->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-chalkboard-teacher text-5xl mb-4 block"></i>
                <p>No seminars to display.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($seminars as $seminar)
                    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm card-hover">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-[#1a5276]/10 rounded-xl p-3 shrink-0">
                                <i class="fas fa-chalkboard-teacher text-[#1a5276] text-xl"></i>
                            </div>
                            <div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $seminar->status === 'upcoming' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }} capitalize">
                                    {{ $seminar->status }}
                                </span>
                            </div>
                        </div>
                        <h3 class="font-bold text-[#0e2f44] mb-2">{{ $seminar->title }}</h3>
                        @if($seminar->speaker)
                            <p class="text-xs text-gray-500 mb-3"><i class="fas fa-user-tie mr-1 text-[#1a5276]"></i>{{ $seminar->speaker }}</p>
                        @endif
                        <div class="flex flex-wrap gap-3 text-xs text-gray-400 mb-4">
                            <span><i class="fas fa-calendar mr-1"></i>{{ $seminar->date->format('d M Y') }}</span>
                            @if($seminar->venue)<span><i class="fas fa-map-marker-alt mr-1"></i>{{ $seminar->venue }}</span>@endif
                        </div>
                        @if($seminar->description)
                            <p class="text-gray-600 text-sm line-clamp-3">{{ strip_tags($seminar->description) }}</p>
                        @endif
                        <a href="{{ route('public.seminars.show', $seminar) }}"
                           class="inline-flex items-center gap-1 mt-4 text-[#1a5276] text-sm font-semibold hover:gap-2 transition-all">
                            View Details <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $seminars->links() }}</div>
        @endif
    </div>
</section>

@endsection
