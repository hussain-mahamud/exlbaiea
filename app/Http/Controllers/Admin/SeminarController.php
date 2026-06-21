<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seminar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::latest()->paginate(15);

        return view('admin.seminars.index', compact('seminars'));
    }

    public function create()
    {
        return view('admin.seminars.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'speaker'     => ['nullable', 'string', 'max:255'],
            'date'        => ['required', 'date'],
            'time'        => ['nullable', 'string', 'max:20'],
            'venue'       => ['nullable', 'string', 'max:255'],
            'status'      => ['required', 'in:upcoming,ongoing,completed,cancelled'],
            'images.*'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $uploadedImages[] = $image->store('seminars/images', 'public');
            }
        }

        $validated['images']     = $uploadedImages ?: null;
        $validated['created_by'] = auth()->id();

        Seminar::create($validated);

        return redirect()->route('admin.seminars.index')
            ->with('success', 'Seminar created successfully.');
    }

    public function show(Seminar $seminar)
    {
        return view('admin.seminars.show', compact('seminar'));
    }

    public function edit(Seminar $seminar)
    {
        return view('admin.seminars.edit', compact('seminar'));
    }

    public function update(Request $request, Seminar $seminar)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'speaker'     => ['nullable', 'string', 'max:255'],
            'date'        => ['required', 'date'],
            'time'        => ['nullable', 'string', 'max:20'],
            'venue'       => ['nullable', 'string', 'max:255'],
            'status'      => ['required', 'in:upcoming,ongoing,completed,cancelled'],
            'images.*'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('images')) {
            // Delete old images
            if (!empty($seminar->images)) {
                foreach ($seminar->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $uploadedImages = [];
            foreach ($request->file('images') as $image) {
                $uploadedImages[] = $image->store('seminars/images', 'public');
            }
            $validated['images'] = $uploadedImages;
        }

        $seminar->update($validated);

        return redirect()->route('admin.seminars.index')
            ->with('success', 'Seminar updated successfully.');
    }

    public function destroy(Seminar $seminar)
    {
        if (!empty($seminar->images)) {
            foreach ($seminar->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $seminar->delete();

        return redirect()->route('admin.seminars.index')
            ->with('success', 'Seminar deleted successfully.');
    }
}
