<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = WorkSchedule::latest('date')->paginate(15);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_name'      => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'date'               => ['required', 'date'],
            'start_time'         => ['nullable', 'string', 'max:20'],
            'end_time'           => ['nullable', 'string', 'max:20'],
            'location'           => ['nullable', 'string', 'max:255'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'is_active'          => ['nullable', 'boolean'],
            'attachment'         => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('schedules/attachments', 'public');
        }

        $validated['is_active']  = $request->boolean('is_active');
        $validated['created_by'] = auth()->id();

        WorkSchedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function show(WorkSchedule $schedule)
    {
        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit(WorkSchedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, WorkSchedule $schedule)
    {
        $validated = $request->validate([
            'activity_name'      => ['required', 'string', 'max:255'],
            'description'        => ['nullable', 'string'],
            'date'               => ['required', 'date'],
            'start_time'         => ['nullable', 'string', 'max:20'],
            'end_time'           => ['nullable', 'string', 'max:20'],
            'location'           => ['nullable', 'string', 'max:255'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'is_active'          => ['nullable', 'boolean'],
            'attachment'         => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('attachment')) {
            if ($schedule->attachment) {
                Storage::disk('public')->delete($schedule->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('schedules/attachments', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(WorkSchedule $schedule)
    {
        if ($schedule->attachment) {
            Storage::disk('public')->delete($schedule->attachment);
        }

        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }
}
