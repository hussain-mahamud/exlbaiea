@extends('layouts.member')
@section('title', 'Member Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-500 text-sm mt-1">Member Portal — Exotic Birds & Animal Import Export Society</p>
</div>

{{-- Status Banner --}}
@php $user = auth()->user(); $member = $user->member; @endphp
@if($user->status === 'active')
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-check-circle text-green-500 text-xl"></i>
        <div>
            <div class="font-semibold text-green-800 text-sm">Active Member</div>
            <div class="text-xs text-green-600">Your membership is active. Enjoy full access to society resources.</div>
        </div>
    </div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @php
        $payments = $user->payments;
        $pendingPayments = $payments->where('status', 'pending')->count();
        $verifiedPayments = $payments->where('status', 'verified')->count();
        $approvals = $user->approvals;
    @endphp
    <div class="bg-white rounded-xl border border-gray-100 p-5 text-center shadow-sm">
        <div class="text-2xl font-extrabold text-[#1a5276]">{{ ucfirst($member?->membership_type ?? 'General') }}</div>
        <div class="text-xs text-gray-500 mt-1">Membership Type</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 text-center shadow-sm">
        <div class="text-2xl font-extrabold text-gray-800">{{ $payments->count() }}</div>
        <div class="text-xs text-gray-500 mt-1">Payments Submitted</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 text-center shadow-sm">
        <div class="text-2xl font-extrabold text-green-600">{{ $verifiedPayments }}</div>
        <div class="text-xs text-gray-500 mt-1">Verified Payments</div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-5 text-center shadow-sm">
        <div class="text-2xl font-extrabold text-yellow-600">{{ $pendingPayments }}</div>
        <div class="text-xs text-gray-500 mt-1">Pending Payments</div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6">
    {{-- Profile Summary --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">My Profile</h3>
            <a href="{{ route('member.profile.edit') }}" class="text-xs text-[#1a5276] hover:underline">Edit</a>
        </div>
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                @if($member?->profile_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->profile_image))
                    <img src="{{ asset('storage/'.$member->profile_image) }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#1a5276]">
                @else
                    <div class="w-16 h-16 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="font-bold text-gray-800">{{ $user->name }}</div>
                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                </div>
            </div>
            <div class="space-y-2 text-sm">
                @if($member?->phone)
                    <div class="flex items-center gap-2 text-gray-600"><i class="fas fa-phone text-[#1a5276] w-4"></i>{{ $member->phone }}</div>
                @endif
                @if($member?->profession)
                    <div class="flex items-center gap-2 text-gray-600"><i class="fas fa-briefcase text-[#1a5276] w-4"></i>{{ $member->profession }}</div>
                @endif
                @if($member?->city || $member?->country)
                    <div class="flex items-center gap-2 text-gray-600"><i class="fas fa-map-marker-alt text-[#1a5276] w-4"></i>{{ collect([$member?->city, $member?->country])->filter()->implode(', ') }}</div>
                @endif
                @if($member?->bird_animal_interest)
                    <div class="flex items-start gap-2 text-gray-600"><i class="fas fa-dove text-[#1a5276] w-4 mt-0.5"></i><span>{{ $member->bird_animal_interest }}</span></div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Payments --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">Recent Payments</h3>
            <a href="{{ route('member.payments') }}" class="text-xs text-[#1a5276] hover:underline">View All</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($payments->take(5) as $payment)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-gray-800">৳{{ number_format($payment->amount, 2) }}</div>
                        <div class="text-xs text-gray-500">{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }} · {{ $payment->payment_date->format('d M Y') }}</div>
                    </div>
                    @php
                        $pColors = ['pending'=>'bg-yellow-100 text-yellow-700','verified'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700'];
                    @endphp
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-400 text-sm">
                    <i class="fas fa-credit-card text-2xl mb-2 block"></i>
                    No payments yet.
                    <a href="{{ route('member.payments.create') }}" class="text-[#1a5276] hover:underline block mt-1">Submit payment</a>
                </div>
            @endforelse
        </div>
        <div class="px-6 py-3 border-t">
            <a href="{{ route('member.payments.create') }}"
               class="w-full py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition text-center block">
                <i class="fas fa-plus mr-1"></i>Submit Payment
            </a>
        </div>
    </div>
</div>
@endsection
