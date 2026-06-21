@extends('layouts.admin')
@section('title', 'Album Images')
@section('page-title')Album: {{ $album->title }}@endsection

@section('content')
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.gallery.index') }}" class="text-sm text-gray-500 hover:text-[#1a5276]"><i class="fas fa-arrow-left mr-1"></i>Back to Albums</a>
    <a href="{{ route('admin.gallery.edit', $album) }}" class="px-4 py-2 bg-yellow-100 text-yellow-700 text-sm font-semibold rounded-lg hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit Album</a>
</div>

{{-- Upload Images --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6" x-data="imageUploader()">
    <h3 class="font-semibold text-gray-800 mb-4">Upload Images</h3>
    <form action="{{ route('admin.gallery.images.upload', $album) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Drop zone --}}
        <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#1a5276] transition cursor-pointer"
             :class="previews.length ? 'border-[#1a5276] bg-[#1a5276]/5' : ''"
             @click="$refs.fileInput.click()"
             @dragover.prevent @drop.prevent="handleDrop($event)">
            <input type="file" name="images[]" multiple accept="image/*" x-ref="fileInput"
                   class="hidden" @change="handleFiles($event.target.files)">
            <template x-if="!previews.length">
                <div>
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-300 mb-3 block"></i>
                    <p class="text-sm text-gray-500 font-medium">Click to select or drag &amp; drop images here</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — max 2MB each — multiple allowed</p>
                </div>
            </template>
            <template x-if="previews.length">
                <div @click.stop>
                    <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2 mb-3">
                        <template x-for="(src, i) in previews" :key="i">
                            <div class="relative group">
                                <img :src="src" class="w-full aspect-square object-cover rounded-lg border border-gray-200">
                                <button type="button" @click="removePreview(i)"
                                        class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="$refs.fileInput.click()"
                            class="text-xs text-[#1a5276] hover:underline"><i class="fas fa-plus mr-1"></i>Add more</button>
                </div>
            </template>
        </div>

        <div class="flex items-center gap-3 mt-4">
            <button type="submit" x-show="previews.length" x-cloak
                    class="px-6 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
                <i class="fas fa-upload mr-2"></i>Upload <span x-text="previews.length"></span> Image(s)
            </button>
            <button type="button" x-show="previews.length" x-cloak @click="clearAll()"
                    class="px-4 py-2.5 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                Clear
            </button>
        </div>
    </form>
</div>

{{-- Images Grid --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
    <h3 class="font-semibold text-gray-800 mb-4">Images <span class="text-gray-400 font-normal">({{ $album->images->count() }})</span></h3>
    @if($album->images->isEmpty())
        <div class="text-center py-12 text-gray-400"><i class="fas fa-images text-4xl mb-3 block"></i>No images yet. Upload some above.</div>
    @else
        <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-7 lg:grid-cols-8 gap-3">
            @foreach($album->images as $image)
                <div class="relative group w-full" style="padding-top:100%">
                    <img src="{{ asset('storage/'.$image->image) }}" alt=""
                         class="absolute inset-0 w-full h-full object-cover rounded-lg border border-gray-100 cursor-pointer"
                         onclick="openLightbox('{{ asset('storage/'.$image->image) }}')">
                    <div class="absolute inset-0 bg-black/50 rounded-lg opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                        <button onclick="openLightbox('{{ asset('storage/'.$image->image) }}')"
                                class="w-8 h-8 bg-white/20 text-white rounded-full flex items-center justify-center hover:bg-white/40 transition text-xs">
                            <i class="fas fa-eye"></i>
                        </button>
                        <form action="{{ route('admin.gallery.images.destroy', $image) }}" method="POST"
                              onsubmit="return confirm('Delete this image?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition text-xs">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Lightbox --}}
<div id="lb" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center" onclick="closeLb()">
    <button class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300 z-10" onclick="closeLb()"><i class="fas fa-times"></i></button>
    <div class="max-w-5xl max-h-screen p-4" onclick="event.stopPropagation()">
        <img id="lb-img" src="" alt="" class="max-w-full max-h-[85vh] object-contain rounded-lg">
    </div>
</div>

<script>
function openLightbox(src) {
    document.getElementById('lb-img').src = src;
    const lb = document.getElementById('lb');
    lb.classList.remove('hidden');
    lb.classList.add('flex');
}
function closeLb() {
    document.getElementById('lb').classList.add('hidden');
    document.getElementById('lb').classList.remove('flex');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });

function imageUploader() {
    return {
        previews: [],
        files: [],
        handleFiles(fileList) {
            Array.from(fileList).forEach(f => {
                this.files.push(f);
                const reader = new FileReader();
                reader.onload = e => this.previews.push(e.target.result);
                reader.readAsDataURL(f);
            });
            this.syncInput();
        },
        handleDrop(e) {
            this.handleFiles(e.dataTransfer.files);
        },
        removePreview(i) {
            this.previews.splice(i, 1);
            this.files.splice(i, 1);
            this.syncInput();
        },
        clearAll() {
            this.previews = [];
            this.files = [];
            this.syncInput();
        },
        syncInput() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f));
            this.$refs.fileInput.files = dt.files;
        }
    };
}
</script>
@endsection
