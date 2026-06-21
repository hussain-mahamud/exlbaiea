@extends('layouts.public')
@section('title', 'About Us')

@section('content')

{{-- Page Header --}}
<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">About Us</h1>
        <p class="text-gray-300">Learn about our society, mission, and leadership</p>
    </div>
</div>

{{-- History --}}
<section class="py-20 bg-white" id="history">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-3">Our Story</p>
                <h2 class="text-3xl font-extrabold text-[#0e2f44] mb-6 section-title">History of EXLBAIEA</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    {{ \App\Models\Setting::getValue('about_history', 'Founded in 2000, EXLBAIEA has been at the forefront of promoting ethical bird and animal trade while supporting conservation efforts across the region.') }}
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Over the years, our society has grown into a strong community of passionate enthusiasts, traders, and conservationists who share a common goal: ensuring the sustainable and ethical trade of exotic birds and animals.
                </p>
            </div>
            <div class="bg-gradient-to-br from-[#1a5276] to-[#0e2f44] rounded-2xl p-8 text-white">
                <h3 class="text-lg font-bold mb-4 text-yellow-400">Our Objectives</h3>
                @php $objectives = explode("\n", \App\Models\Setting::getValue('about_objectives', "Facilitate legal trade\nSupport conservation\nEducate members\nAdvocate for animal welfare")); @endphp
                <ul class="space-y-3">
                    @foreach($objectives as $obj)
                        @if(trim($obj))
                            <li class="flex items-start gap-3 text-sm">
                                <i class="fas fa-check-circle text-yellow-400 mt-0.5 shrink-0"></i>
                                <span>{{ trim($obj) }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="py-20 bg-gray-50" id="mission">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Our Purpose</p>
            <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title inline-block">Mission & Vision</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-bullseye text-[#1a5276] text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0e2f44] mb-3">Our Mission</h3>
                <p class="text-gray-600 leading-relaxed">{{ \App\Models\Setting::getValue('about_mission', 'Promote ethical and legal trade while supporting wildlife conservation.') }}</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-eye text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0e2f44] mb-3">Our Vision</h3>
                <p class="text-gray-600 leading-relaxed">{{ \App\Models\Setting::getValue('about_vision', 'A world where exotic trade coexists with conservation.') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- President Message --}}
<section class="py-20 bg-white" id="president">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Leadership</p>
            <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title inline-block">President's Message</h2>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10">
            <div class="flex items-center gap-6 mb-8">
                @php $presidentPhoto = \App\Models\Setting::getValue('president_photo'); @endphp
                @if($presidentPhoto)
                    <img src="{{ asset('storage/'.$presidentPhoto) }}" alt="President" class="w-24 h-24 rounded-full object-cover border-4 border-[#1a5276]">
                @else
                    <div class="w-24 h-24 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-3xl font-bold shrink-0">P</div>
                @endif
                <div>
                    <h3 class="text-xl font-bold text-[#0e2f44]">{{ \App\Models\Setting::getValue('president_name', 'Dr. Ahmed Rahman') }}</h3>
                    <p class="text-gray-500">{{ \App\Models\Setting::getValue('president_designation', 'President, EXLBAIEA') }}</p>
                    <div class="flex gap-1 mt-2">
                        @for($i=0;$i<5;$i++)<i class="fas fa-star text-yellow-400 text-sm"></i>@endfor
                    </div>
                </div>
            </div>
            <div class="relative">
                <i class="fas fa-quote-left text-6xl text-[#1a5276]/10 absolute -top-4 -left-2"></i>
                <p class="text-gray-600 leading-relaxed pl-8 italic text-lg">
                    {{ \App\Models\Setting::getValue('president_message', 'On behalf of EXLBAIEA, I welcome all members and enthusiasts. Our society stands committed to promoting ethical practices in the import and export of exotic birds and animals while ensuring their welfare and conservation.') }}
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Secretary Message --}}
<section class="py-20 bg-gray-50" id="secretary">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <p class="text-yellow-600 text-sm font-semibold uppercase tracking-widest mb-2">Leadership</p>
            <h2 class="text-3xl font-extrabold text-[#0e2f44] section-title inline-block">Secretary General's Message</h2>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10">
            <div class="flex items-center gap-6 mb-8">
                @php $secPhoto = \App\Models\Setting::getValue('secretary_photo'); @endphp
                @if($secPhoto)
                    <img src="{{ asset('storage/'.$secPhoto) }}" alt="Secretary" class="w-24 h-24 rounded-full object-cover border-4 border-yellow-400">
                @else
                    <div class="w-24 h-24 bg-yellow-400 rounded-full flex items-center justify-center text-[#0e2f44] text-3xl font-bold shrink-0">S</div>
                @endif
                <div>
                    <h3 class="text-xl font-bold text-[#0e2f44]">{{ \App\Models\Setting::getValue('secretary_name', 'Mrs. Fatima Begum') }}</h3>
                    <p class="text-gray-500">{{ \App\Models\Setting::getValue('secretary_designation', 'Secretary General, EXLBAIEA') }}</p>
                    <div class="flex gap-1 mt-2">
                        @for($i=0;$i<5;$i++)<i class="fas fa-star text-yellow-400 text-sm"></i>@endfor
                    </div>
                </div>
            </div>
            <div class="relative">
                <i class="fas fa-quote-left text-6xl text-yellow-400/20 absolute -top-4 -left-2"></i>
                <p class="text-gray-600 leading-relaxed pl-8 italic text-lg">
                    {{ \App\Models\Setting::getValue('secretary_message', 'As Secretary General, I am proud to serve a society that champions both ethical trade and animal welfare. Together we can build a sustainable future for exotic wildlife.') }}
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
