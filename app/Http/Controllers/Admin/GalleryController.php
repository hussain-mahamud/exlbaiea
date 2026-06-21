<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = GalleryAlbum::withCount('images')->latest()->paginate(15);

        return view('admin.gallery.index', compact('albums'));
    }

    public function create()
    {
        $categories = $this->categories();
        return view('admin.gallery.create', compact('categories'));
    }

    private function categories(): array
    {
        return ['Events', 'Seminars', 'Workshops', 'Annual Meeting', 'Field Trips', 'Awards', 'Members', 'Other'];
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category'    => ['nullable', 'string', 'max:100'],
            'is_active'   => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('gallery/covers', 'public');
        }

        $validated['is_active']  = $request->boolean('is_active');
        $validated['created_by'] = auth()->id();

        GalleryAlbum::create($validated);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Album created successfully.');
    }

    public function show(GalleryAlbum $album)
    {
        $album->load('images');

        return view('admin.gallery.show', compact('album'));
    }

    public function edit(GalleryAlbum $album)
    {
        $categories = $this->categories();
        return view('admin.gallery.edit', compact('album', 'categories'));
    }

    public function update(Request $request, GalleryAlbum $album)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category'    => ['nullable', 'string', 'max:100'],
            'is_active'   => ['nullable', 'boolean'],
            'sort_order'  => ['nullable', 'integer'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('gallery/covers', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $album->update($validated);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Album updated successfully.');
    }

    public function destroy(GalleryAlbum $album)
    {
        // Delete all images in the album
        foreach ($album->images as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }

        if ($album->cover_image) {
            Storage::disk('public')->delete($album->cover_image);
        }

        $album->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Album deleted successfully.');
    }

    public function uploadImages(Request $request, GalleryAlbum $album)
    {
        $request->validate([
            'images'    => ['required', 'array'],
            'images.*'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        foreach ($request->file('images') as $imageFile) {
            $path = $imageFile->store('gallery/images', 'public');

            GalleryImage::create([
                'album_id'   => $album->id,
                'image'      => $path,
                'caption'    => null,
                'sort_order' => 0,
            ]);
        }

        return redirect()->route('admin.gallery.show', $album)
            ->with('success', 'Images uploaded successfully.');
    }

    public function deleteImage(GalleryImage $image)
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return redirect()->back()
            ->with('success', 'Image deleted successfully.');
    }
}
