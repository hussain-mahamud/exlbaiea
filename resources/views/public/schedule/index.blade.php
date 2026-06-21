@extends('layouts.public')
@section('title', 'Activity Schedule')

@section('content')

{{-- Page Header --}}
<div class="hero-gradient py-16 text-white">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-extrabold mb-2">Activity Schedule</h1>
        <p class="text-gray-300">Upcoming and past society activities</p>
    </div>
</div>

<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">

        {{-- Upcoming --}}
        <div class="mb-16">
            <h2 class="text-2xl font-bold text-[#0e2f44] mb-6 section-title">Upcoming Activities</h2>
            @if($upcoming->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-2xl text-gray-400">
                    <i class="fas fa-calendar text-4xl mb-3 block"></i>
                    <p>No upcoming activities scheduled.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <thead class="bg-[#1a5276] text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Activity</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Responsible</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($upcoming as $schedule)
                                <tr class="hover:bg-blue-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-[#0e2f44]">{{ $schedule->activity_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->date->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') : '-' }}
                                        @if($schedule->end_time) – {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }} @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->location ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $schedule->responsible_person ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $upcoming->links() }}</div>
            @endif
        </div>

        {{-- Past --}}
        <div>
            <h2 class="text-2xl font-bold text-[#0e2f44] mb-6 section-title">Past Activities</h2>
            @if($past->isEmpty())
                <div class="text-center py-12 bg-gray-50 rounded-2xl text-gray-400">
                    <i class="fas fa-history text-4xl mb-3 block"></i>
                    <p>No past activities to display.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden opacity-80">
                        <thead class="bg-gray-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Activity</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold">Responsible</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($past as $schedule)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-700">{{ $schedule->activity_name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $schedule->date->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') : '-' }}
                                        @if($schedule->end_time) – {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }} @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $schedule->location ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $schedule->responsible_person ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $past->links() }}</div>
            @endif
        </div>

    </div>
</section>

@endsection
