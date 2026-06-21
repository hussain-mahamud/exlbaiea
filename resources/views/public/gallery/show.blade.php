@extends('layouts.public')
@section('title', $album->title)

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <a href="{{ route('public.gallery') }}" class="inline-flex items-center gap-2 text-gray-300 hover:text-white text-sm mb-4 transition">
            <i class="fas fa-arrow-left"></i> Back to Gallery
        </a>
        <h1 class="text-4xl font-extrabold mb-2">{{ $album->title }}</h1>
        @if($album->description)
            <p class="text-gray-300">{{ $album->description }}</p>
        @endif
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        @if($images->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-camera text-5xl mb-4 block"></i>
                <p>No images in this album yet.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($images as $image)
                    <div class="overflow-hidden rounded-xl aspect-square shadow-sm hover:shadow-md transition">
                        <img src="{{ asset('storage/'.$image->image) }}" alt="{{ $image->caption ?? $album->title }}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-500 cursor-pointer"
                             onclick="openLightbox('{{ asset('storage/'.$image->image) }}', '{{ addslashes($image->caption ?? '') }}')">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Simple Lightbox --}}
<div id="lightbox" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center" onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 z-10" onclick="closeLightbox()">
        <i class="fas fa-times"></i>
    </button>
    <div class="max-w-5xl max-h-screen p-4" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[85vh] object-contain rounded-lg">
        <p id="lightbox-caption" class="text-gray-300 text-center text-sm mt-3"></p>
    </div>
</div>

<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption;
    const lb = document.getElementById('lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex');
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

@endsection
