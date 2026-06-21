@extends('layouts.admin')
@section('title', 'Approval Queue')
@section('page-title', 'Approval Queue')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b bg-yellow-50">
        <div class="flex items-center gap-2">
            <i class="fas fa-clock text-yellow-600"></i>
            <h3 class="font-semibold text-yellow-800">Members Awaiting Your Approval</h3>
            <span class="bg-yellow-200 text-yellow-800 text-xs font-bold px-2 py-0.5 rounded-full">{{ $approvals->count() }}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-50">
        @forelse($approvals as $approval)
            @php $member = $approval->member ?? $approval; @endphp
            <div class="px-6 py-5 flex flex-wrap items-start gap-4">
                <div class="w-12 h-12 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-lg font-bold shrink-0">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h4 class="font-semibold text-gray-800">{{ $member->name }}</h4>
                        <span class="text-xs text-gray-400">Level {{ $approval->approval_level }}</span>
                    </div>
                    <div class="text-sm text-gray-500">{{ $member->email }}</div>
                    @if($member->member?->phone)
                        <div class="text-xs text-gray-400 mt-0.5"><i class="fas fa-phone mr-1"></i>{{ $member->member->phone }}</div>
                    @endif
                    <div class="text-xs text-gray-400 mt-1">Applied {{ $approval->created_at->diffForHumans() }}</div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.members.show', $member) }}"
                       class="px-4 py-2 border border-[#1a5276] text-[#1a5276] text-xs font-medium rounded-lg hover:bg-blue-50 transition">
                        <i class="fas fa-eye mr-1"></i>View Profile
                    </a>
                    <div x-data="{ showApprove: false, showReject: false }">
                        <div class="flex gap-2">
                            <button @click="showApprove=true"
                                    class="px-4 py-2 bg-green-500 text-white text-xs font-semibold rounded-lg hover:bg-green-600 transition">
                                <i class="fas fa-check mr-1"></i>Approve
                            </button>
                            <button @click="showReject=true"
                                    class="px-4 py-2 bg-red-500 text-white text-xs font-semibold rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                        </div>
                        {{-- Approve Modal --}}
                        <div x-show="showApprove" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-xl p-6 w-96 shadow-xl" @click.stop>
                                <h3 class="font-bold text-gray-800 mb-3">Approve Membership</h3>
                                <p class="text-sm text-gray-600 mb-4">You are about to approve <strong>{{ $member->name }}</strong>.</p>
                                <form action="{{ route('admin.members.approve', $member) }}" method="POST">
                                    @csrf
                                    <textarea name="remarks" rows="2" placeholder="Remarks (optional)"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-4 focus:outline-none focus:ring-2 focus:ring-green-400/30"></textarea>
                                    <div class="flex gap-2">
                                        <button type="submit" class="flex-1 py-2 bg-green-500 text-white text-sm font-semibold rounded-lg hover:bg-green-600">Confirm Approve</button>
                                        <button type="button" @click="showApprove=false" class="flex-1 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- Reject Modal --}}
                        <div x-show="showReject" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-xl p-6 w-96 shadow-xl" @click.stop>
                                <h3 class="font-bold text-gray-800 mb-3">Reject Membership</h3>
                                <p class="text-sm text-gray-600 mb-4">You are about to reject <strong>{{ $member->name }}</strong>.</p>
                                <form action="{{ route('admin.members.reject', $member) }}" method="POST">
                                    @csrf
                                    <textarea name="remarks" rows="2" placeholder="Reason for rejection (required)" required
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-4 focus:outline-none focus:ring-2 focus:ring-red-400/30"></textarea>
                                    <div class="flex gap-2">
                                        <button type="submit" class="flex-1 py-2 bg-red-500 text-white text-sm font-semibold rounded-lg hover:bg-red-600">Confirm Reject</button>
                                        <button type="button" @click="showReject=false" class="flex-1 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-16 text-center text-gray-400">
                <i class="fas fa-check-circle text-green-400 text-4xl mb-3 block"></i>
                <p class="font-medium text-gray-500">No pending approvals</p>
                <p class="text-sm mt-1">All membership applications have been processed.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
