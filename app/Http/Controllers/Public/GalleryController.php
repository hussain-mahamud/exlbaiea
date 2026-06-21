<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;

class GalleryController extends Controller
{
    public function index()
    {
        $activeCategory = request('category', '');

        $query = GalleryAlbum::where('is_active', true)->withCount('images')->orderBy('sort_order');

        if ($activeCategory) {
            $query->where('category', $activeCategory);
        }

        $albums     = $query->get();
        $categories = GalleryAlbum::where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.gallery.index', compact('albums', 'categories', 'activeCategory'));
    }

    public function show(GalleryAlbum $album)
    {
        $images = $album->images()->orderBy('sort_order')->get();
        return view('public.gallery.show', compact('album', 'images'));
    }
}
