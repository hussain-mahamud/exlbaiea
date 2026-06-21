@extends('layouts.admin')
@section('title', 'Notices')
@section('page-title', 'Notices')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.notices.create') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Add Notice
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Publish Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Attachment</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($notices as $notice)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $notice->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $notice->publish_date->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $notice->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $notice->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($notice->attachment)
                                <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="text-[#1a5276] text-xs hover:underline"><i class="fas fa-paperclip mr-1"></i>View</a>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.notices.edit', $notice) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                <form action="{{ route('admin.notices.destroy', $notice) }}" method="POST" onsubmit="return confirm('Delete this notice?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-bell text-3xl mb-2 block"></i>No notices yet. <a href="{{ route('admin.notices.create') }}" class="text-[#1a5276] hover:underline">Add first notice</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $notices->links() }}</div>
</div>
@endsection
