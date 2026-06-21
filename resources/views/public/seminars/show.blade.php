@extends('layouts.public')
@section('title', $seminar->title)

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <a href="{{ route('public.seminars') }}" class="inline-flex items-center gap-2 text-gray-300 hover:text-white text-sm mb-4 transition">
            <i class="fas fa-arrow-left"></i> Back to Seminars
        </a>
        <h1 class="text-4xl font-extrabold mb-3">{{ $seminar->title }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-gray-300 text-sm">
            <span><i class="fas fa-calendar mr-1 text-yellow-400"></i>{{ $seminar->date->format('d M Y') }}</span>
            @if($seminar->speaker)<span><i class="fas fa-user-tie mr-1 text-yellow-400"></i>{{ $seminar->speaker }}</span>@endif
            @if($seminar->venue)<span><i class="fas fa-map-marker-alt mr-1 text-yellow-400"></i>{{ $seminar->venue }}</span>@endif
            <span class="capitalize bg-white/20 px-3 py-0.5 rounded-full">{{ $seminar->status }}</span>
        </div>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        @if($seminar->description)
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($seminar->description)) !!}
            </div>
        @endif
    </div>
</section>

@endsection
