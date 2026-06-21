<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Seminar;

class SeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::whereIn('status', ['upcoming', 'completed'])->orderByDesc('date')->paginate(9);
        return view('public.seminars.index', compact('seminars'));
    }

    public function show(Seminar $seminar)
    {
        return view('public.seminars.show', compact('seminar'));
    }
}
