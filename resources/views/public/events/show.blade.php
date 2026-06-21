@extends('layouts.public')
@section('title', $event->title)

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <a href="{{ route('public.events') }}" class="inline-flex items-center gap-2 text-gray-300 hover:text-white text-sm mb-4 transition">
            <i class="fas fa-arrow-left"></i> Back to Events
        </a>
        <h1 class="text-4xl font-extrabold mb-2">{{ $event->title }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-gray-300 text-sm mt-3">
            <span><i class="fas fa-calendar mr-1 text-yellow-400"></i>{{ $event->date->format('d M Y') }}</span>
            @if($event->venue)<span><i class="fas fa-map-marker-alt mr-1 text-yellow-400"></i>{{ $event->venue }}</span>@endif
            <span class="capitalize bg-white/20 px-3 py-0.5 rounded-full">{{ $event->status }}</span>
        </div>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        @if($event->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($event->image))
            <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}"
                 class="w-full h-80 object-cover rounded-2xl mb-10 shadow-md">
        @endif
        <div class="prose max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($event->description)) !!}
        </div>
    </div>
</section>

@endsection
