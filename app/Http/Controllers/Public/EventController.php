<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $upcoming = Event::where('status', 'upcoming')->orderBy('date')->paginate(9, ['*'], 'upcoming_page');
        $past     = Event::whereIn('status', ['completed', 'cancelled'])->orderByDesc('date')->paginate(9, ['*'], 'past_page');

        return view('public.events.index', compact('upcoming', 'past'));
    }

    public function show(Event $event)
    {
        return view('public.events.show', compact('event'));
    }
}
