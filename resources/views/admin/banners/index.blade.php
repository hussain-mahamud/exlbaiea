@extends('layouts.admin')
@section('title', 'Banners')
@section('page-title', 'Hero Banners')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.banners.create') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Add Banner
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase w-20">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Subtitle</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sort</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($banners as $banner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3">
                            <img src="{{ asset('storage/'.$banner->image) }}" class="h-10 w-16 object-cover rounded-lg border">
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $banner->title ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 text-xs max-w-xs truncate">{{ $banner->subtitle ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $banner->sort_order ?? 0 }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $banner->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-image text-3xl mb-2 block"></i>No banners yet. <a href="{{ route('admin.banners.create') }}" class="text-[#1a5276] hover:underline">Add first banner</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $banners->links() }}</div>
</div>
@endsection
