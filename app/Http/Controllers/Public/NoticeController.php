<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::where('is_active', true)
            ->where('publish_date', '<=', today())
            ->orderByDesc('publish_date')
            ->paginate(10);

        return view('public.notices.index', compact('notices'));
    }

    public function show(Notice $notice)
    {
        return view('public.notices.show', compact('notice'));
    }
}
