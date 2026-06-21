@extends('layouts.admin')
@section('title', 'Members')
@section('page-title', 'All Members')

@section('content')
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    {{-- Filters --}}
    <div class="px-6 py-4 border-b bg-gray-50 flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                   class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30 w-64">
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1a5276]/30">
                <option value="">All Statuses</option>
                @foreach(['pending','active','inactive','suspended','blocked'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-[#1a5276] text-white text-sm rounded-lg hover:bg-[#154360] transition">
                <i class="fas fa-search mr-1"></i>Filter
            </button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.members.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">{{ $user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                    @if($user->member?->phone)
                                        <div class="text-xs text-gray-400">{{ $user->member->phone }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ ucfirst($user->member?->membership_type ?? '-') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'active'    => 'bg-green-100 text-green-700',
                                    'pending'   => 'bg-yellow-100 text-yellow-700',
                                    'inactive'  => 'bg-gray-100 text-gray-700',
                                    'suspended' => 'bg-orange-100 text-orange-700',
                                    'blocked'   => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$user->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.members.show', $user) }}"
                                   class="px-3 py-1.5 bg-[#1a5276] text-white text-xs rounded hover:bg-[#154360] transition">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open=!open"
                                            class="px-3 py-1.5 bg-gray-100 text-gray-700 text-xs rounded hover:bg-gray-200 transition">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div x-show="open" x-cloak @click.away="open=false"
                                         class="absolute right-0 top-full mt-1 w-36 bg-white border shadow-lg rounded-lg py-1 z-10">
                                        @foreach(['active','inactive','suspended','blocked'] as $s)
                                            @if($user->status !== $s)
                                                <form action="{{ route('admin.members.status', $user) }}" method="POST">
                                                    @csrf @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $s }}">
                                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs text-gray-700 hover:bg-gray-50">
                                                        Set {{ ucfirst($s) }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-users text-3xl mb-2 block"></i>No members found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">
        {{ $users->withQueryString()->links() }}
    </div>
</div>
@endsection
