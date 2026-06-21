@extends('layouts.public')
@section('title', 'Gallery')

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Photo Gallery</h1>
        <p class="text-gray-300">Memories from our events and activities</p>
    </div>
</div>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Category Tabs --}}
        @if($categories->isNotEmpty())
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('public.gallery') }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition
                      {{ $activeCategory === '' ? 'bg-[#1a5276] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                All
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('public.gallery', ['category' => $cat]) }}"
               class="px-5 py-2 rounded-full text-sm font-semibold transition
                      {{ $activeCategory === $cat ? 'bg-[#1a5276] text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif

        @if($albums->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-images text-5xl mb-4 block"></i>
                <p>No albums {{ $activeCategory ? 'in this category' : 'available' }}.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($albums as $album)
                    <a href="{{ route('public.gallery.show', $album) }}"
                       class="relative group overflow-hidden rounded-2xl aspect-square block shadow-sm hover:shadow-lg transition">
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
                                @if($album->category)
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-white/20 text-white text-xs rounded-full">{{ $album->category }}</span>
                                @endif
                                @if($album->images_count)
                                    <p class="text-gray-300 text-xs mt-1">{{ $album->images_count }} photos</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
