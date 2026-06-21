<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->paginate(15);

        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        $parentMenus = Menu::whereNull('parent_id')->orderBy('sort_order')->get();

        return view('admin.menus.create', compact('parentMenus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label'        => ['required', 'string', 'max:100'],
            'url'          => ['required', 'string', 'max:500'],
            'parent_id'    => ['nullable', 'exists:menus,id'],
            'sort_order'   => ['nullable', 'integer'],
            'is_active'    => ['nullable', 'boolean'],
            'open_new_tab' => ['nullable', 'boolean'],
        ]);

        $validated['is_active']    = $request->boolean('is_active');
        $validated['open_new_tab'] = $request->boolean('open_new_tab');

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu item created successfully.');
    }

    public function show(Menu $menu)
    {
        $menu->load('parent', 'children');

        return view('admin.menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $parentMenus = Menu::whereNull('parent_id')
            ->where('id', '!=', $menu->id)
            ->orderBy('sort_order')
            ->get();

        return view('admin.menus.edit', compact('menu', 'parentMenus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'label'        => ['required', 'string', 'max:100'],
            'url'          => ['required', 'string', 'max:500'],
            'parent_id'    => ['nullable', 'exists:menus,id'],
            'sort_order'   => ['nullable', 'integer'],
            'is_active'    => ['nullable', 'boolean'],
            'open_new_tab' => ['nullable', 'boolean'],
        ]);

        $validated['is_active']    = $request->boolean('is_active');
        $validated['open_new_tab'] = $request->boolean('open_new_tab');

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu item updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
