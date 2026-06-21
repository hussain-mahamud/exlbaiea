@extends('layouts.admin')
@section('title', 'Gallery')
@section('page-title', 'Gallery Albums')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.gallery.create') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Add Album
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase w-16">Cover</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Images</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sort</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($albums as $album)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3">
                            @if($album->cover_image)
                                <img src="{{ asset('storage/'.$album->cover_image) }}" class="h-10 w-14 object-cover rounded-lg border">
                            @else
                                <div class="h-10 w-14 bg-gray-100 rounded-lg flex items-center justify-center"><i class="fas fa-image text-gray-300"></i></div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $album->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $album->category ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $album->images_count ?? 0 }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $album->sort_order ?? 0 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $album->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $album->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.gallery.show', $album) }}" class="px-3 py-1.5 bg-blue-100 text-blue-700 text-xs rounded hover:bg-blue-200 transition"><i class="fas fa-images mr-1"></i>Images</a>
                                <a href="{{ route('admin.gallery.edit', $album) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                <form action="{{ route('admin.gallery.destroy', $album) }}" method="POST" onsubmit="return confirm('Delete this album and all its images?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-images text-3xl mb-2 block"></i>No albums yet. <a href="{{ route('admin.gallery.create') }}" class="text-[#1a5276] hover:underline">Add first album</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $albums->links() }}</div>
</div>
@endsection
