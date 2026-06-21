@extends('layouts.admin')
@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Profile Info Card --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex items-center gap-6">
        @if($user->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo))
            <img src="{{ asset('storage/'.$user->profile_photo) }}" class="w-20 h-20 rounded-full object-cover border-4 border-[#1a5276] shrink-0">
        @else
            <div class="w-20 h-20 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-3xl font-bold shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
            <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            <span class="inline-block mt-1 px-3 py-0.5 bg-[#1a5276]/10 text-[#1a5276] text-xs font-semibold rounded-full capitalize">
                {{ str_replace('_', ' ', $user->role) }}
            </span>
            <span class="inline-block mt-1 ml-1 px-3 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded-full capitalize">{{ $user->status }}</span>
        </div>
    </div>

    {{-- Edit Profile Form --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Edit Profile</h3>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4"
              x-data="{ preview: '{{ $user->profile_photo ? asset('storage/'.$user->profile_photo) : '' }}' }">
            @csrf @method('PUT')

            {{-- Photo picker --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo</label>
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-[#1a5276]/30 bg-gray-100 shrink-0 cursor-pointer flex items-center justify-center"
                         @click="$refs.photoInput.click()">
                        <template x-if="preview">
                            <img :src="preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!preview">
                            <span class="text-2xl font-bold text-[#1a5276]">{{ strtoupper(substr($user->name,0,1)) }}</span>
                        </template>
                    </div>
                    <div>
                        <input type="file" name="photo" accept="image/*" x-ref="photoInput" class="hidden"
                               @change="const f=$event.target.files[0]; if(f){const r=new FileReader();r.onload=e=>preview=e.target.result;r.readAsDataURL(f)}">
                        <button type="button" @click="$refs.photoInput.click()"
                                class="px-4 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-camera mr-1"></i>Change Photo
                        </button>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — max 2MB</p>
                        <template x-if="preview && '{{ $user->profile_photo }}' !== ''">
                            <button type="button" @click="preview=''; $refs.photoInput.value=''"
                                    class="text-xs text-red-500 hover:underline mt-1 block"><i class="fas fa-times mr-1"></i>Remove photo</button>
                        </template>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
            </div>

            <button type="submit" class="px-6 py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-5 text-sm uppercase tracking-wide border-b pb-3">Change Password</h3>
        <form action="{{ route('admin.profile.password.update') }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password <span class="text-red-500">*</span></label>
                <input type="password" name="current_password" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
            </div>
            <button type="submit" class="px-6 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-lock mr-2"></i>Change Password
            </button>
        </form>
    </div>

    {{-- Account Info --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide border-b pb-3">Account Information</h3>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-50">
                <dt class="text-gray-500">Role</dt>
                <dd class="font-medium text-gray-800 capitalize">{{ str_replace('_', ' ', $user->role) }}</dd>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-50">
                <dt class="text-gray-500">Status</dt>
                <dd class="font-medium capitalize px-2.5 py-0.5 rounded-full {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $user->status }}</dd>
            </div>
            <div class="flex justify-between py-2">
                <dt class="text-gray-500">Member Since</dt>
                <dd class="font-medium text-gray-800">{{ $user->created_at->format('d M Y') }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
