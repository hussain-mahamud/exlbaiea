@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<div class="max-w-sm w-full">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Welcome back</h1>
        <p class="text-gray-500 text-sm mt-1">Sign in to your EXLBAIEA account</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full px-4 py-2.5 border @error('email') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" id="password" name="password" required
                       class="w-full px-4 py-2.5 pr-10 border @error('password') border-red-400 @else border-gray-300 @enderror rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 focus:border-[#1a5276]">
                <button type="button" @click="show=!show" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i :class="show ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 text-[#1a5276] rounded border-gray-300">
                <span class="text-sm text-gray-600">Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-sm text-[#1a5276] hover:underline">Forgot password?</a>
        </div>

        <button type="submit"
                class="w-full py-2.5 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition focus:outline-none focus:ring-2 focus:ring-[#1a5276]/40">
            Sign In
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Not a member?
        <a href="{{ route('register') }}" class="text-[#1a5276] font-medium hover:underline">Join Society</a>
    </p>
    <p class="mt-2 text-center text-sm text-gray-500">
        <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left mr-1"></i>Back to website
        </a>
    </p>
</div>
@endsection
