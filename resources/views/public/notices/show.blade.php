@extends('layouts.public')
@section('title', $notice->title)

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <a href="{{ route('public.notices') }}" class="inline-flex items-center gap-2 text-gray-300 hover:text-white text-sm mb-4 transition">
            <i class="fas fa-arrow-left"></i> Back to Notices
        </a>
        <h1 class="text-4xl font-extrabold mb-3">{{ $notice->title }}</h1>
        <span class="text-gray-300 text-sm"><i class="fas fa-calendar mr-1 text-yellow-400"></i>{{ $notice->publish_date->format('d M Y') }}</span>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        @if($notice->attachment)
            <div class="mb-8 p-4 bg-blue-50 border border-blue-100 rounded-xl flex items-center gap-3">
                <i class="fas fa-paperclip text-[#1a5276]"></i>
                <span class="text-sm text-gray-700">Attachment:</span>
                <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank"
                   class="text-[#1a5276] text-sm font-semibold hover:underline flex items-center gap-1">
                    <i class="fas fa-download"></i> Download File
                </a>
            </div>
        @endif
        @if($notice->description)
            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($notice->description)) !!}
            </div>
        @endif
    </div>
</section>

@endsection
