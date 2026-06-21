<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Notice;
use App\Models\Rule;
use App\Models\Seminar;
use App\Models\Setting;
use App\Models\WorkSchedule;

class HomeController extends Controller
{
    public function index()
    {
        $banners     = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $events      = Event::upcoming()->limit(3)->get();
        $seminars    = Seminar::where('status', 'upcoming')->orderBy('date')->limit(3)->get();
        $notices     = Notice::active()->orderByDesc('publish_date')->limit(5)->get();
        $rules       = Rule::where('is_active', true)->orderBy('sort_order')->limit(4)->get();
        $schedules   = WorkSchedule::where('is_active', true)->where('date', '>=', today())->orderBy('date')->limit(5)->get();
        $albums      = GalleryAlbum::where('is_active', true)->orderBy('sort_order')->limit(6)->get();

        return view('public.home', compact(
            'banners', 'events', 'seminars', 'notices', 'rules', 'schedules', 'albums'
        ));
    }

    public function about()
    {
        return view('public.about');
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function storeContact(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        \App\Models\ContactMessage::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        return back()->with('success', 'Your message has been sent. We will get back to you soon!');
    }
}
