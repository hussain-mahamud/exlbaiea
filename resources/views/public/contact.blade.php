@extends('layouts.public')
@section('title', 'Contact Us')

@section('content')

{{-- Page Header --}}
<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Contact Us</h1>
        <p class="text-gray-300">Get in touch with EXLBAIEA</p>
    </div>
</div>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid lg:grid-cols-5 gap-10">
            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6">
                <h2 class="text-2xl font-bold text-[#0e2f44] mb-6">Get In Touch</h2>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-map-marker-alt text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Address</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_address', '123 Bird Street, Dhaka, Bangladesh') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-phone text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Phone</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_phone', '+880-1234-567890') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-[#1a5276]/10 rounded-xl flex items-center justify-center shrink-0">
                        <i class="fas fa-envelope text-[#1a5276]"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-[#0e2f44] text-sm">Email</h4>
                        <p class="text-gray-600 text-sm mt-1">{{ \App\Models\Setting::getValue('contact_email', 'info@exlbaiea.org') }}</p>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3 bg-gray-50 rounded-2xl p-8">
                <h3 class="font-bold text-[#0e2f44] text-lg mb-6">Send us a message</h3>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 mb-6 flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('public.contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <input type="text" name="phone" placeholder="Phone (optional)" value="{{ old('phone') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        </div>
                        <div>
                            <input type="text" name="subject" placeholder="Subject" value="{{ old('subject') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                        </div>
                    </div>
                    <textarea name="message" rows="5" placeholder="Your message..." required
                              class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    <button type="submit"
                            class="px-8 py-3 bg-[#1a5276] text-white font-semibold text-sm rounded-lg hover:bg-[#154360] transition">
                        <i class="fas fa-paper-plane mr-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
