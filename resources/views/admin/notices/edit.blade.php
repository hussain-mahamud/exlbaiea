@extends('layouts.admin')
@section('title', 'Edit Notice')
@section('page-title', 'Edit Notice')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('admin.notices.update', $notice) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $notice->title) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ old('description', $notice->description) }}</textarea>
            </div>
            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Publish Date <span class="text-red-500">*</span></label>
                    <input type="date" name="publish_date" value="{{ old('publish_date', $notice->publish_date->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Attachment</label>
                    @if($notice->attachment)
                        <div class="mb-2 flex items-center gap-2">
                            <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="text-[#1a5276] text-xs hover:underline"><i class="fas fa-paperclip mr-1"></i>Current file</a>
                            <span class="text-gray-400 text-xs">— upload new to replace</span>
                        </div>
                    @endif
                    <input type="file" name="attachment" accept=".pdf,.doc,.docx" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $notice->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-[#1a5276]">
                <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible on website)</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition"><i class="fas fa-save mr-2"></i>Update Notice</button>
                <a href="{{ route('admin.notices.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
