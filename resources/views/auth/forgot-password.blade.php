@extends('layouts.auth')
@section('title', 'Forgot Password')

@section('content')
<div class="max-w-sm w-full">
    <div class="mb-8">
        <div class="w-12 h-12 bg-[#1a5276]/10 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-lock text-[#1a5276] text-xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Forgot Password?</h1>
        <p class="text-gray-500 text-sm mt-1">Enter your email and we'll send a reset link.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-2.5 border @error('email') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
            Send Reset Link
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        <a href="{{ route('login') }}" class="text-[#1a5276] hover:underline">
            <i class="fas fa-arrow-left mr-1"></i>Back to login
        </a>
    </p>
</div>
@endsection
