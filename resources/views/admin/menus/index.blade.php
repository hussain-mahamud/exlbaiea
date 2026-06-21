@extends('layouts.admin')
@section('title', 'Menus')
@section('page-title', 'Menu Management')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.menus.create') }}" class="px-4 py-2 bg-[#1a5276] text-white text-sm font-semibold rounded-lg hover:bg-[#154360] transition">
        <i class="fas fa-plus mr-1"></i>Add Menu Item
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Label</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">URL</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sub-items</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sort</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3 font-medium text-gray-800"><i class="fas fa-grip-lines text-gray-300 mr-2"></i>{{ $menu->label }}</td>
                        <td class="px-6 py-3 text-gray-500 font-mono text-xs">{{ $menu->url }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $menu->children->count() }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $menu->sort_order }}</td>
                        <td class="px-6 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $menu->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $menu->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="px-3 py-1.5 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Delete this menu item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @foreach($menu->children as $child)
                        <tr class="border-b bg-gray-50/50 hover:bg-gray-50 transition">
                            <td class="px-6 py-2 text-gray-600 pl-12"><i class="fas fa-level-up-alt fa-rotate-90 text-gray-300 mr-2"></i>{{ $child->label }}</td>
                            <td class="px-6 py-2 text-gray-400 font-mono text-xs">{{ $child->url }}</td>
                            <td class="px-6 py-2 text-gray-400">—</td>
                            <td class="px-6 py-2 text-gray-400">{{ $child->sort_order }}</td>
                            <td class="px-6 py-2">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $child->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $child->is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="px-6 py-2">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.menus.edit', $child) }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs rounded hover:bg-yellow-200 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
                                    <form action="{{ route('admin.menus.destroy', $child) }}" method="POST" onsubmit="return confirm('Delete this menu item?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded hover:bg-red-200 transition"><i class="fas fa-trash mr-1"></i>Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400"><i class="fas fa-bars text-3xl mb-2 block"></i>No menu items. <a href="{{ route('admin.menus.create') }}" class="text-[#1a5276] hover:underline">Add first item</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t">{{ $menus->links() }}</div>
</div>
@endsection
