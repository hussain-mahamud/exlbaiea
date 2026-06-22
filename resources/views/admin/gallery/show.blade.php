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
        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#1a5276] transition cursor-pointer"
             :class="previews.length ? 'border-[#1a5276] bg-[#1a5276]/5 py-4' : ''"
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
                <p class="text-xs text-gray-500"><i class="fas fa-check-circle text-green-500 mr-1"></i><span x-text="previews.length"></span> image(s) selected — drag more here or click to add</p>
            </template>
        </div>

        {{-- Preview grid (outside drop zone so padding-top trick works correctly) --}}
        <template x-if="previews.length">
            <div class="mt-4">
                <div class="flex flex-wrap gap-3 mb-3">
                    <template x-for="(src, i) in previews" :key="i">
                        <div class="relative group rounded-lg border border-gray-200 shrink-0" style="width:calc(25% - 0.75rem); height:200px; overflow:hidden">
                            <img :src="src" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover">
                            <button type="button" @click="removePreview(i)"
                                    class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition" style="z-index:2">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </template>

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
        <div class="flex flex-wrap gap-3">
            @foreach($album->images as $image)
                <div class="relative group rounded-lg border border-gray-100 shrink-0" style="width:calc(25% - 0.75rem); height:200px; overflow:hidden">
                    <img src="{{ asset('storage/'.$image->image) }}" alt=""
                         style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; cursor:pointer"
                         onclick="openLightbox('{{ asset('storage/'.$image->image) }}')">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2" style="z-index:1">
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

{{-- Image Modal --}}
<div id="lb" onclick="closeLb()" style="z-index:9999; display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); align-items:center; justify-content:center;">
    <div onclick="event.stopPropagation()" style="position:relative; width:700px; max-width:90vw; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.4);">
        {{-- Header --}}
        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid #e5e7eb;">
            <span style="font-size:14px; font-weight:600; color:#374151;">Image Preview</span>
            <button onclick="closeLb()" style="width:32px; height:32px; border-radius:50%; border:none; background:#f3f4f6; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; color:#6b7280;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        {{-- Image --}}
        <div style="width:100%; height:460px; background:#f9fafb; display:flex; align-items:center; justify-content:center;">
            <img id="lb-img" src="" alt="" style="max-width:100%; max-height:100%; object-fit:contain;">
        </div>
    </div>
</div>

<script>
function openLightbox(src) {
    document.getElementById('lb-img').src = src;
    const lb = document.getElementById('lb');
    lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLb() {
    const lb = document.getElementById('lb');
    lb.style.display = 'none';
    lb.querySelector('#lb-img').src = '';
    document.body.style.overflow = '';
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
