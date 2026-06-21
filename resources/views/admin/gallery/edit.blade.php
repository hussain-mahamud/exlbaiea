@extends('layouts.admin')
@section('title', 'Edit Album')
@section('page-title', 'Edit Gallery Album')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.gallery.update', $album) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Album Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $album->title) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ old('description', $album->description) }}</textarea>
            </div>
            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white">
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $album->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $album->sort_order) }}" min="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
            </div>
            <div x-data="{ preview: '{{ $album->cover_image ? asset('storage/'.$album->cover_image) : '' }}', hasExisting: {{ $album->cover_image ? 'true' : 'false' }} }">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
                <div class="flex items-start gap-4">
                    <div class="w-28 h-28 rounded-xl border-2 border-dashed overflow-hidden flex items-center justify-center bg-gray-50 shrink-0 cursor-pointer"
                         :class="preview ? 'border-[#1a5276]' : 'border-gray-300'"
                         @click="$refs.coverInput.click()">
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!preview">
                            <div class="text-center text-gray-400 text-xs px-2">
                                <i class="fas fa-image text-2xl mb-1 block"></i>Click to select
                            </div>
                        </template>
                    </div>
                    <div class="flex-1 pt-1">
                        <input type="file" name="cover_image" accept="image/*" x-ref="coverInput"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20"
                               @change="const f=$event.target.files[0]; if(f){const r=new FileReader();r.onload=e=>{preview=e.target.result;hasExisting=false};r.readAsDataURL(f)}">
                        <p class="text-xs text-gray-400 mt-2" x-text="hasExisting ? 'Current cover shown — upload new to replace' : 'JPG, PNG, WebP — max 2MB'"></p>
                        <template x-if="preview && !hasExisting">
                            <button type="button"
                                    @click="preview='{{ $album->cover_image ? asset('storage/'.$album->cover_image) : '' }}'; hasExisting={{ $album->cover_image ? 'true' : 'false' }}; $refs.coverInput.value=''"
                                    class="mt-2 text-xs text-red-500 hover:underline"><i class="fas fa-times mr-1"></i>Revert to existing</button>
                        </template>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $album->is_active) ? 'checked' : '' }} class="rounded border-gray-300">
                <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible on website)</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition"><i class="fas fa-save mr-2"></i>Update Album</button>
                <a href="{{ route('admin.gallery.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
