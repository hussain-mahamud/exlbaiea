@extends('layouts.public')
@section('title', 'Notices')

@section('content')

<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Notices</h1>
        <p class="text-gray-300">Official announcements and notices from EXLBAIEA</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">
        @if($notices->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-bell-slash text-5xl mb-4 block"></i>
                <p>No notices available.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($notices as $notice)
                    <div class="flex items-start gap-4 p-5 bg-gray-50 hover:bg-blue-50 rounded-xl border border-gray-100 hover:border-[#1a5276]/20 transition group">
                        <div class="bg-[#1a5276] rounded-lg p-2.5 shrink-0 text-white">
                            <i class="fas fa-bell text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-[#0e2f44] group-hover:text-[#1a5276] transition">
                                <a href="{{ route('public.notices.show', $notice) }}">{{ $notice->title }}</a>
                            </h4>
                            @if($notice->description)
                                <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ strip_tags($notice->description) }}</p>
                            @endif
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xs text-gray-400 block">{{ $notice->publish_date->format('d M Y') }}</span>
                            @if($notice->attachment)
                                <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank"
                                   class="text-xs text-[#1a5276] mt-1 inline-flex items-center gap-1 hover:underline">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $notices->links() }}</div>
        @endif
    </div>
</section>

@endsection
