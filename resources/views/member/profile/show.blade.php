@extends('layouts.member')
@section('title', 'My Profile')

@section('content')
@php $user = auth()->user(); $member = $user->member; @endphp
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
    <div class="flex gap-2">
        <a href="{{ route('member.profile.edit') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
            <i class="fas fa-edit mr-1"></i>Edit Profile
        </a>
        <a href="{{ route('member.profile.password') }}" class="px-4 py-2 border border-gray-300 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
            <i class="fas fa-lock mr-1"></i>Change Password
        </a>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center">
        @if($member?->profile_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->profile_image))
            <img src="{{ asset('storage/'.$member->profile_image) }}" class="w-24 h-24 rounded-full object-cover border-4 border-[#1a5276] mx-auto mb-4">
        @else
            <div class="w-24 h-24 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        <h2 class="font-bold text-gray-800 text-lg">{{ $user->name }}</h2>
        <p class="text-gray-500 text-sm">{{ $user->email }}</p>
        <div class="mt-3">
            @php $statusColors = ['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','inactive'=>'bg-gray-100 text-gray-700','suspended'=>'bg-orange-100 text-orange-700','blocked'=>'bg-red-100 text-red-700']; @endphp
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$user->status] ?? 'bg-gray-100 text-gray-700' }}">
                {{ ucfirst($user->status) }}
            </span>
        </div>
        @if($member)
            <div class="mt-3 text-xs text-gray-500 bg-[#1a5276]/5 rounded-lg py-2">
                {{ ucfirst($member->membership_type) }} Member
                @if($member->membership_number) · #{{ $member->membership_number }} @endif
            </div>
        @endif
    </div>

    <div class="md:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide">Personal Information</h3>
            <dl class="grid grid-cols-2 gap-4 text-sm">
                <div><dt class="text-gray-500">Phone</dt><dd class="font-medium text-gray-800">{{ $member?->phone ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Date of Birth</dt><dd class="font-medium text-gray-800">{{ $member?->date_of_birth?->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Profession</dt><dd class="font-medium text-gray-800">{{ $member?->profession ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Country</dt><dd class="font-medium text-gray-800">{{ $member?->country ?? '-' }}</dd></div>
                <div class="col-span-2"><dt class="text-gray-500">Address</dt><dd class="font-medium text-gray-800">{{ $member?->address ? $member->address.', '.($member->city ?? '') : '-' }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide">Society Information</h3>
            <dl class="grid grid-cols-1 gap-4 text-sm">
                <div><dt class="text-gray-500">Bird/Animal Interest</dt><dd class="font-medium text-gray-800">{{ $member?->bird_animal_interest ?? '-' }}</dd></div>
                <div><dt class="text-gray-500">Experience</dt><dd class="font-medium text-gray-800">{{ $member?->experience ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>
</div>
@endsection
