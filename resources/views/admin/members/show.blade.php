@extends('layouts.admin')
@section('title', 'Member Profile')
@section('page-title', 'Member Profile')

@section('content')
@php $member = $user->member; @endphp
<div class="grid md:grid-cols-3 gap-6">
    {{-- Left: Profile Card --}}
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
        @php $statusColors = ['active'=>'bg-green-100 text-green-700','pending'=>'bg-yellow-100 text-yellow-700','inactive'=>'bg-gray-100 text-gray-700','suspended'=>'bg-orange-100 text-orange-700','blocked'=>'bg-red-100 text-red-700']; @endphp
        <span class="inline-block mt-3 px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$user->status] ?? 'bg-gray-100 text-gray-700' }}">
            {{ ucfirst($user->status) }}
        </span>
        <div class="mt-4 text-xs text-gray-500">Joined {{ $user->created_at->format('d M Y') }}</div>

        {{-- Change Status --}}
        <div class="mt-4">
            <label class="block text-xs text-gray-400 mb-1 text-left">Account Status</label>
            <form action="{{ route('admin.members.status', $user) }}" method="POST">
                @csrf @method('PUT')
                <select name="status" onchange="this.form.submit()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none text-center bg-white">
                    @foreach(['active','inactive','suspended','blocked'] as $s)
                        <option value="{{ $s }}" {{ $user->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Role Assignment --}}
        @if(auth()->user()->isSuperAdmin())
        <div class="mt-3">
            <label class="block text-xs text-gray-400 mb-1 text-left">Role</label>
            <form action="{{ route('admin.members.role', $user) }}" method="POST">
                @csrf @method('PUT')
                <select name="role" onchange="this.form.submit()"
                        class="w-full px-3 py-2 border border-yellow-300 rounded-lg text-sm focus:outline-none text-center bg-yellow-50">
                    <option value="member"      {{ $user->role === 'member'      ? 'selected' : '' }}>Member</option>
                    <option value="secretary"   {{ $user->role === 'secretary'   ? 'selected' : '' }}>Secretary</option>
                    <option value="president"   {{ $user->role === 'president'   ? 'selected' : '' }}>President</option>
                    <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
            </form>
        </div>
        @endif
    </div>

    {{-- Right: Details --}}
    <div class="md:col-span-2 space-y-4">
        {{-- Personal Info --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide">Personal Information</h3>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500 text-xs">Phone</dt><dd class="font-medium">{{ $member?->phone ?? '-' }}</dd></div>
                <div><dt class="text-gray-500 text-xs">Date of Birth</dt><dd class="font-medium">{{ $member?->date_of_birth?->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-gray-500 text-xs">Profession</dt><dd class="font-medium">{{ $member?->profession ?? '-' }}</dd></div>
                <div><dt class="text-gray-500 text-xs">Country</dt><dd class="font-medium">{{ $member?->country ?? '-' }}</dd></div>
                <div><dt class="text-gray-500 text-xs">Membership Type</dt><dd class="font-medium">{{ ucfirst($member?->membership_type ?? '-') }}</dd></div>
                <div><dt class="text-gray-500 text-xs">Address</dt><dd class="font-medium">{{ collect([$member?->address, $member?->city])->filter()->implode(', ') ?: '-' }}</dd></div>
                @if($member?->bird_animal_interest)
                    <div class="col-span-2"><dt class="text-gray-500 text-xs">Bird/Animal Interest</dt><dd class="font-medium">{{ $member->bird_animal_interest }}</dd></div>
                @endif
            </dl>
        </div>

        {{-- Payments --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide">Payment History</h3>
            @if($user->payments->count())
                <div class="divide-y divide-gray-50">
                    @foreach($user->payments as $payment)
                        <div class="py-3 flex items-center justify-between text-sm">
                            <div>
                                <div class="font-medium">৳{{ number_format($payment->amount, 2) }}</div>
                                <div class="text-xs text-gray-500">{{ ucfirst(str_replace('_',' ',$payment->payment_method)) }} · {{ $payment->payment_date->format('d M Y') }}</div>
                            </div>
                            @php $pc = ['pending'=>'bg-yellow-100 text-yellow-700','verified'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pc[$payment->status] ?? 'bg-gray-100' }}">{{ ucfirst($payment->status) }}</span>
                                @if($payment->payment_proof)
                                    <a href="{{ asset('storage/'.$payment->payment_proof) }}" target="_blank" class="text-xs text-[#1a5276] hover:underline"><i class="fas fa-file mr-1"></i>Proof</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm">No payments submitted.</p>
            @endif
        </div>

        {{-- Approval History --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="font-semibold text-gray-800 mb-4 text-sm uppercase tracking-wide">Approval History</h3>
            @if($user->approvals->count())
                <div class="divide-y divide-gray-50">
                    @foreach($user->approvals as $approval)
                        <div class="py-3 flex items-center justify-between text-sm">
                            <div>
                                <div class="font-medium">Level {{ $approval->approval_level }}</div>
                                <div class="text-xs text-gray-500">{{ $approval->approver?->name ?? 'Unassigned' }}</div>
                                @if($approval->remarks)<div class="text-xs text-gray-400 mt-0.5">{{ $approval->remarks }}</div>@endif
                            </div>
                            @php $ac = ['pending'=>'bg-yellow-100 text-yellow-700','approved'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $ac[$approval->status] ?? 'bg-gray-100' }}">{{ ucfirst($approval->status) }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm">No approval records.</p>
            @endif

            {{-- Approve/Reject Actions (if still pending) --}}
            @if($user->status === 'pending')
                <div class="mt-4 flex gap-3" x-data="{ showApprove: false, showReject: false }">
                    <button @click="showApprove=true" class="px-4 py-2 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition">
                        <i class="fas fa-check mr-1"></i>Approve
                    </button>
                    <button @click="showReject=true" class="px-4 py-2 bg-red-500 text-white text-xs font-semibold rounded-lg hover:bg-red-600 transition">
                        <i class="fas fa-times mr-1"></i>Reject
                    </button>
                    {{-- Approve Modal --}}
                    <div x-show="showApprove" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                            <h3 class="font-bold mb-4">Approve Membership</h3>
                            <form action="{{ route('admin.members.approve', $user) }}" method="POST">
                                @csrf
                                <textarea name="remarks" rows="2" placeholder="Remarks (optional)"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-4 focus:outline-none focus:ring-2 focus:ring-green-400/30"></textarea>
                                <div class="flex gap-2">
                                    <button type="submit" class="flex-1 py-2 bg-green-500 text-white text-sm font-semibold rounded-lg">Confirm</button>
                                    <button type="button" @click="showApprove=false" class="flex-1 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    {{-- Reject Modal --}}
                    <div x-show="showReject" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-xl p-6 w-96 shadow-xl">
                            <h3 class="font-bold mb-4">Reject Membership</h3>
                            <form action="{{ route('admin.members.reject', $user) }}" method="POST">
                                @csrf
                                <textarea name="remarks" rows="2" placeholder="Reason (required)" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-4 focus:outline-none focus:ring-2 focus:ring-red-400/30"></textarea>
                                <div class="flex gap-2">
                                    <button type="submit" class="flex-1 py-2 bg-red-500 text-white text-sm font-semibold rounded-lg">Confirm</button>
                                    <button type="button" @click="showReject=false" class="flex-1 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="mt-4">
    <a href="{{ route('admin.members.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
        <i class="fas fa-arrow-left mr-1"></i>Back to Members
    </a>
</div>
@endsection
