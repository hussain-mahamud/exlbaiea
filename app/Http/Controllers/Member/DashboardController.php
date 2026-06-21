<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('member', 'payments', 'approvals');

        return view('member.dashboard', compact('user'));
    }
}
