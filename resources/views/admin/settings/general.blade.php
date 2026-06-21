@extends('layouts.admin')
@section('title', 'General Settings')
@section('page-title', 'General Settings')

@section('content')
<div class="max-w-3xl">
    <form action="{{ route('admin.settings.general.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Site Logo --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Site Logo</h3>
            @if(!empty($settings['site_logo']))
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ asset('storage/'.$settings['site_logo']) }}" class="h-14 w-auto border rounded-lg">
                    <span class="text-xs text-gray-400">Current logo — upload new to replace</span>
                </div>
            @endif
            <input type="file" name="site_logo" accept="image/*"
                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
            <p class="text-xs text-gray-400 mt-1">Recommended: transparent PNG, max 2MB</p>
        </div>

        {{-- Contact Info --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Contact Information</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea name="contact_address" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['contact_address'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
            </div>
        </div>

        {{-- Social Links --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Social Media Links</h3>
            <div class="grid md:grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fab fa-facebook text-blue-600 mr-1"></i>Facebook URL</label>
                    <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fab fa-twitter text-sky-500 mr-1"></i>Twitter URL</label>
                    <input type="url" name="social_twitter" value="{{ $settings['social_twitter'] ?? '' }}" placeholder="https://twitter.com/..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1"><i class="fab fa-youtube text-red-600 mr-1"></i>YouTube URL</label>
                    <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
            </div>
        </div>

        {{-- About / History --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">About the Society <span class="text-xs text-gray-400 normal-case font-normal">(shown on Home & About pages)</span></h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">History / Introduction</label>
                    <textarea name="about_history" rows="4" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['about_history'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mission</label>
                    <textarea name="about_mission" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['about_mission'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Vision</label>
                    <textarea name="about_vision" rows="2" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['about_vision'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Objectives <span class="text-gray-400 text-xs">(one per line)</span></label>
                    <textarea name="about_objectives" rows="5" placeholder="Facilitate legal trade&#10;Support conservation&#10;Educate members&#10;Advocate for animal welfare" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['about_objectives'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- President --}}
        @php
            $presidentUsers = $adminUsers->filter(fn($u) => $u->role === 'president' || $u->role === 'super_admin');
            $currentPresidentName = $settings['president_name'] ?? '';
        @endphp
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6"
             x-data="{
                users: {{ $adminUsers->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'role'=>ucfirst(str_replace('_',' ',$u->role)).' , EXLBAIEA'])->values()->toJson() }},
                selected: '{{ $currentPresidentName }}',
                selectUser(name, role) { this.selected = name; document.getElementById('president_name').value = name; document.getElementById('president_designation').value = role; }
             }">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">President's Message <span class="text-xs text-gray-400 normal-case font-normal">(shown on Home & About pages)</span></h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select from registered users <span class="text-gray-400 text-xs">(auto-fills name & designation)</span></label>
                    <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white"
                            @change="let u = users.find(x=>x.name===($event.target.value)); if(u) selectUser(u.name, u.role)">
                        <option value="">— Pick a user to auto-fill —</option>
                        @foreach($adminUsers as $u)
                            <option value="{{ $u->name }}" {{ ($settings['president_name'] ?? '') === $u->name ? 'selected' : '' }}>
                                {{ $u->name }} ({{ ucfirst(str_replace('_',' ',$u->role)) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" id="president_name" name="president_name" value="{{ $settings['president_name'] ?? '' }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Designation</label>
                    <input type="text" id="president_designation" name="president_designation" value="{{ $settings['president_designation'] ?? '' }}" placeholder="e.g. President, EXLBAIEA"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                    @if(!empty($settings['president_photo']))
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ asset('storage/'.$settings['president_photo']) }}" class="w-14 h-14 rounded-full object-cover border-2 border-[#1a5276]">
                            <span class="text-xs text-gray-400">Upload new to replace</span>
                        </div>
                    @endif
                    <input type="file" name="president_photo" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea name="president_message" rows="4" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['president_message'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Secretary --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6"
             x-data="{
                users: {{ $adminUsers->map(fn($u) => ['id'=>$u->id,'name'=>$u->name,'role'=>ucfirst(str_replace('_',' ',$u->role)).' , EXLBAIEA'])->values()->toJson() }},
                selectUser(name, role) { document.getElementById('secretary_name').value = name; document.getElementById('secretary_designation').value = role; }
             }">
            <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Secretary's Message <span class="text-xs text-gray-400 normal-case font-normal">(shown on Home & About pages)</span></h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select from registered users <span class="text-gray-400 text-xs">(auto-fills name & designation)</span></label>
                    <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 bg-white"
                            @change="let u = users.find(x=>x.name===($event.target.value)); if(u) selectUser(u.name, u.role)">
                        <option value="">— Pick a user to auto-fill —</option>
                        @foreach($adminUsers as $u)
                            <option value="{{ $u->name }}" {{ ($settings['secretary_name'] ?? '') === $u->name ? 'selected' : '' }}>
                                {{ $u->name }} ({{ ucfirst(str_replace('_',' ',$u->role)) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" id="secretary_name" name="secretary_name" value="{{ $settings['secretary_name'] ?? '' }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Designation</label>
                    <input type="text" id="secretary_designation" name="secretary_designation" value="{{ $settings['secretary_designation'] ?? '' }}" placeholder="e.g. Secretary General, EXLBAIEA"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                    @if(!empty($settings['secretary_photo']))
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ asset('storage/'.$settings['secretary_photo']) }}" class="w-14 h-14 rounded-full object-cover border-2 border-yellow-400">
                            <span class="text-xs text-gray-400">Upload new to replace</span>
                        </div>
                    @endif
                    <input type="file" name="secretary_photo" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1a5276]/10 file:text-[#1a5276] file:font-medium hover:file:bg-[#1a5276]/20">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea name="secretary_message" rows="4" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">{{ $settings['secretary_message'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="px-8 py-3 bg-[#1a5276] text-white font-semibold text-sm rounded-lg hover:bg-[#154360] transition">
            <i class="fas fa-save mr-2"></i>Save All Settings
        </button>
    </form>
</div>
@endsection
