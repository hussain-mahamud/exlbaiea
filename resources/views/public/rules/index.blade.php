@extends('layouts.public')
@section('title', 'Rules & Regulations')

@section('content')

{{-- Page Header --}}
<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Rules & Regulations</h1>
        <p class="text-gray-300">Guidelines and policies of EXLBAIEA</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4">

        {{-- Search --}}
        <form method="GET" action="{{ route('public.rules') }}" class="mb-10">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search rules..."
                       class="flex-1 px-4 py-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                <button type="submit" class="px-6 py-3 bg-[#1a5276] text-white rounded-lg text-sm font-semibold hover:bg-[#154360] transition">
                    <i class="fas fa-search mr-1"></i> Search
                </button>
                @if(request('search'))
                    <a href="{{ route('public.rules') }}" class="px-4 py-3 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">Clear</a>
                @endif
            </div>
        </form>

        @if($rules->isEmpty())
            <div class="text-center py-20 text-gray-400">
                <i class="fas fa-book-open text-5xl mb-4 block"></i>
                <p>No rules found{{ request('search') ? ' for "'.request('search').'"' : '' }}.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($rules as $i => $rule)
                    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                                <span class="text-[#1a5276] font-bold text-sm">{{ str_pad($rules->firstItem() + $i, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-[#0e2f44] text-base mb-2">{{ $rule->title }}</h3>
                                @if($rule->content)
                                    <div class="text-gray-600 text-sm leading-relaxed prose max-w-none">
                                        {!! nl2br(e($rule->content)) !!}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $rules->links() }}
            </div>
        @endif
    </div>
</section>

@endsection
