<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;

class ScheduleController extends Controller
{
    public function index()
    {
        $upcoming = WorkSchedule::where('is_active', true)
            ->where('date', '>=', today())
            ->orderBy('date')
            ->paginate(10, ['*'], 'upcoming_page');

        $past = WorkSchedule::where('is_active', true)
            ->where('date', '<', today())
            ->orderByDesc('date')
            ->paginate(10, ['*'], 'past_page');

        return view('public.schedule.index', compact('upcoming', 'past'));
    }
}
