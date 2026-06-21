@extends('layouts.admin')
@section('title', 'Seminars')
@section('page-title', 'Seminars')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.seminars.create') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Add Seminar
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Speaker</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Venue</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($seminars as $seminar)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $seminar->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seminar->speaker ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seminar->date->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $seminar->venue ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @php $sc = ['upcoming'=>'bg-green-100 text-green-700','ongoing'=>'bg-blue-100 text-blue-700','completed'=>'bg-gray-100 text-gray-700','cancelled'=>'bg-red-100 text-red-700']; @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $sc[$seminar->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($seminar->status) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.seminars.edit', $seminar) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                <form action="{{ route('admin.seminars.destroy', $seminar) }}" method="POST" onsubmit="return confirm('Delete this seminar?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-chalkboard-teacher text-3xl mb-2 block"></i>No seminars yet. <a href="{{ route('admin.seminars.create') }}" class="text-[#1a5276] hover:underline">Add first seminar</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $seminars->links() }}</div>
</div>
@endsection
