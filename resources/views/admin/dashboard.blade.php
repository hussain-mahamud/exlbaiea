@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    @php
        $cards = [
            ['label' => 'Total Members', 'value' => $total_members, 'icon' => 'users', 'color' => 'blue', 'route' => 'admin.members.index'],
            ['label' => 'Pending Approvals', 'value' => $pending_approvals, 'icon' => 'clock', 'color' => 'yellow', 'route' => 'admin.members.approvals'],
            ['label' => 'Active Members', 'value' => $active_members, 'icon' => 'user-check', 'color' => 'green', 'route' => 'admin.members.index'],
            ['label' => 'Events', 'value' => $events_count, 'icon' => 'calendar', 'color' => 'purple', 'route' => 'admin.events.index'],
            ['label' => 'Seminars', 'value' => $seminars_count, 'icon' => 'chalkboard-teacher', 'color' => 'indigo', 'route' => 'admin.seminars.index'],
            ['label' => 'Notices', 'value' => $notices_count, 'icon' => 'bell', 'color' => 'orange', 'route' => 'admin.notices.index'],
        ];
        $colorMap = [
            'blue'   => 'bg-blue-50 text-blue-700 border-blue-100',
            'yellow' => 'bg-yellow-50 text-yellow-700 border-yellow-100',
            'green'  => 'bg-green-50 text-green-700 border-green-100',
            'purple' => 'bg-purple-50 text-purple-700 border-purple-100',
            'indigo' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
            'orange' => 'bg-orange-50 text-orange-700 border-orange-100',
        ];
    @endphp
    @foreach($cards as $card)
        <a href="{{ route($card['route']) }}"
           class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm hover:shadow-md transition card-hover">
            <div class="{{ $colorMap[$card['color']] }} w-10 h-10 rounded-lg flex items-center justify-center mb-3 border">
                <i class="fas fa-{{ $card['icon'] }} text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-gray-800">{{ number_format($card['value']) }}</div>
            <div class="text-xs text-gray-500 mt-0.5">{{ $card['label'] }}</div>
        </a>
    @endforeach
</div>

{{-- Finance Row --}}
<div class="grid md:grid-cols-3 gap-4 mb-6">
    <div class="bg-green-50 border border-green-100 rounded-xl p-5">
        <div class="flex items-center justify-between mb-1">
            <span class="text-sm text-green-700 font-medium">Total Income</span>
            <i class="fas fa-arrow-up text-green-500"></i>
        </div>
        <div class="text-2xl font-extrabold text-green-800">৳{{ number_format($total_income, 2) }}</div>
        <a href="{{ route('admin.finance.income') }}" class="text-xs text-green-600 hover:underline mt-1 inline-block">View Details</a>
    </div>
    <div class="bg-red-50 border border-red-100 rounded-xl p-5">
        <div class="flex items-center justify-between mb-1">
            <span class="text-sm text-red-700 font-medium">Total Expense</span>
            <i class="fas fa-arrow-down text-red-500"></i>
        </div>
        <div class="text-2xl font-extrabold text-red-800">৳{{ number_format($total_expense, 2) }}</div>
        <a href="{{ route('admin.finance.expense') }}" class="text-xs text-red-600 hover:underline mt-1 inline-block">View Details</a>
    </div>
    <div class="{{ $balance >= 0 ? 'bg-blue-50 border-blue-100' : 'bg-orange-50 border-orange-100' }} border rounded-xl p-5">
        <div class="flex items-center justify-between mb-1">
            <span class="text-sm {{ $balance >= 0 ? 'text-blue-700' : 'text-orange-700' }} font-medium">Net Balance</span>
            <i class="fas fa-{{ $balance >= 0 ? 'equals' : 'exclamation' }} {{ $balance >= 0 ? 'text-blue-500' : 'text-orange-500' }}"></i>
        </div>
        <div class="text-2xl font-extrabold {{ $balance >= 0 ? 'text-blue-800' : 'text-orange-800' }}">৳{{ number_format(abs($balance), 2) }}</div>
        <a href="{{ route('admin.finance.reports') }}" class="text-xs {{ $balance >= 0 ? 'text-blue-600' : 'text-orange-600' }} hover:underline mt-1 inline-block">Financial Report</a>
    </div>
</div>

{{-- Tables Row --}}
<div class="grid lg:grid-cols-2 gap-6">
    {{-- Pending Members --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">Pending Approvals</h3>
            <a href="{{ route('admin.members.approvals') }}" class="text-xs text-[#1a5276] hover:underline">View All</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pending_members as $member)
                <div class="flex items-center gap-3 px-6 py-3">
                    <div class="w-8 h-8 bg-[#1a5276] rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0">
                        {{ strtoupper(substr($member->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 truncate">{{ $member->name }}</div>
                        <div class="text-xs text-gray-500 truncate">{{ $member->email }}</div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.members.show', $member) }}"
                           class="text-xs px-2.5 py-1 bg-[#1a5276] text-white rounded hover:bg-[#154360] transition">Review</a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-400 text-sm">
                    <i class="fas fa-check-circle text-green-400 text-2xl mb-2 block"></i>No pending approvals
                </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="font-semibold text-gray-800 text-sm">Quick Actions</h3>
        </div>
        <div class="p-6 grid grid-cols-2 gap-3">
            @php
                $actions = [
                    ['route' => 'admin.events.create', 'icon' => 'calendar-plus', 'label' => 'Add Event', 'color' => 'bg-blue-50 text-blue-700 hover:bg-blue-100'],
                    ['route' => 'admin.seminars.create', 'icon' => 'chalkboard-teacher', 'label' => 'Add Seminar', 'color' => 'bg-purple-50 text-purple-700 hover:bg-purple-100'],
                    ['route' => 'admin.notices.create', 'icon' => 'bell', 'label' => 'Post Notice', 'color' => 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100'],
                    ['route' => 'admin.gallery.create', 'icon' => 'images', 'label' => 'Add Gallery', 'color' => 'bg-pink-50 text-pink-700 hover:bg-pink-100'],
                    ['route' => 'admin.finance.income', 'icon' => 'plus-circle', 'label' => 'Add Income', 'color' => 'bg-green-50 text-green-700 hover:bg-green-100'],
                    ['route' => 'admin.settings.general', 'icon' => 'cog', 'label' => 'Settings', 'color' => 'bg-gray-50 text-gray-700 hover:bg-gray-100'],
                ];
            @endphp
            @foreach($actions as $action)
                <a href="{{ route($action['route']) }}"
                   class="{{ $action['color'] }} flex items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-{{ $action['icon'] }} w-4"></i>{{ $action['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<style>.card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); }</style>
@endsection
