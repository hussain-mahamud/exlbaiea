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
                                <th class="px-6 py-3 text-left text-xs font-semibold">Details</th>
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
                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex items-center gap-2">
                                            @if($schedule->description)
                                                <button onclick="showDesc({{ $schedule->id }})"
                                                        class="inline-flex items-center gap-1 px-3 py-1 bg-[#1a5276]/10 text-[#1a5276] text-xs font-medium rounded-full hover:bg-[#1a5276]/20 transition">
                                                    <i class="fas fa-info-circle"></i> Details
                                                </button>
                                                <div id="desc-{{ $schedule->id }}" class="hidden">{{ $schedule->description }}</div>
                                            @endif
                                            @if($schedule->attachment)
                                                <a href="{{ asset('storage/'.$schedule->attachment) }}" download
                                                   class="inline-flex items-center gap-1 px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-full hover:bg-green-100 transition">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @endif
                                            @if(!$schedule->description && !$schedule->attachment)
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </div>
                                    </td>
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
                                <th class="px-6 py-3 text-left text-xs font-semibold">Details</th>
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
                                    <td class="px-6 py-4 text-sm">
                                        <div class="flex items-center gap-2">
                                            @if($schedule->description)
                                                <button onclick="showDesc({{ $schedule->id }})"
                                                        class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full hover:bg-gray-200 transition">
                                                    <i class="fas fa-info-circle"></i> Details
                                                </button>
                                                <div id="desc-{{ $schedule->id }}" class="hidden">{{ $schedule->description }}</div>
                                            @endif
                                            @if($schedule->attachment)
                                                <a href="{{ asset('storage/'.$schedule->attachment) }}" download
                                                   class="inline-flex items-center gap-1 px-3 py-1 bg-green-50 text-green-700 text-xs font-medium rounded-full hover:bg-green-100 transition">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @endif
                                            @if(!$schedule->description && !$schedule->attachment)
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </div>
                                    </td>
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

{{-- Description Modal --}}
<div id="desc-modal" onclick="closeDesc()" style="z-index:9999; display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div onclick="event.stopPropagation()" style="position:relative; width:560px; max-width:90vw; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.3);">
        <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-bottom:1px solid #e5e7eb; background:#1a5276;">
            <span id="desc-modal-title" style="font-size:14px; font-weight:700; color:#fff;">Activity Details</span>
            <button onclick="closeDesc()" style="width:28px; height:28px; border-radius:50%; border:none; background:rgba(255,255,255,0.2); cursor:pointer; color:#fff; font-size:13px;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div style="padding:20px 24px;">
            <p id="desc-modal-body" style="font-size:14px; color:#374151; line-height:1.7; white-space:pre-wrap;"></p>
        </div>
    </div>
</div>

<script>
function showDesc(id) {
    const text = document.getElementById('desc-' + id).textContent.trim();
    document.getElementById('desc-modal-body').textContent = text;
    document.getElementById('desc-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeDesc() {
    document.getElementById('desc-modal').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDesc(); });
</script>

@endsection
