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
                    <div class="rounded-xl shadow-sm hover:shadow-md transition overflow-hidden" style="height:220px; cursor:pointer"
                         onclick="openLightbox('{{ asset('storage/'.$image->image) }}', '{{ addslashes($image->caption ?? $album->title) }}')">
                        <img src="{{ asset('storage/'.$image->image) }}" alt="{{ $image->caption ?? $album->title }}"
                             style="width:100%; height:100%; object-fit:cover; display:block; transition:transform 0.5s"
                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Image Modal --}}
<div id="lightbox" onclick="closeLightbox()" style="z-index:9999; display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); align-items:center; justify-content:center;">
    <div onclick="event.stopPropagation()" style="position:relative; width:700px; max-width:90vw; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.4);">
        {{-- Header --}}
        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid #e5e7eb;">
            <span id="lightbox-caption" style="font-size:14px; font-weight:600; color:#374151;">Image Preview</span>
            <button onclick="closeLightbox()" style="width:32px; height:32px; border-radius:50%; border:none; background:#f3f4f6; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; color:#6b7280;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        {{-- Image --}}
        <div style="width:100%; height:460px; background:#f9fafb; display:flex; align-items:center; justify-content:center;">
            <img id="lightbox-img" src="" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
        </div>
    </div>
</div>

<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    const cap = document.getElementById('lightbox-caption');
    cap.textContent = caption || 'Image Preview';
    const lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    const lb = document.getElementById('lightbox');
    lb.style.display = 'none';
    document.getElementById('lightbox-img').src = '';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

@endsection
