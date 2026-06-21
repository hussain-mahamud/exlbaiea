<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ExpenseRecord;
use App\Models\IncomeRecord;
use App\Models\MembershipPayment;
use App\Models\Notice;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        // Member counts
        $total_members      = User::where('role', User::MEMBER)->count();
        $pending_approvals  = User::where('role', User::MEMBER)->where('status', User::PENDING)->count();
        $active_members     = User::where('role', User::MEMBER)->where('status', User::ACTIVE)->count();

        // Content counts
        $events_count   = Event::count();
        $seminars_count = Seminar::count();
        $notices_count  = Notice::count();

        // Finance totals
        $total_income      = IncomeRecord::sum('amount');
        $total_expense     = ExpenseRecord::sum('amount');
        $membership_income = MembershipPayment::where('status', 'verified')->sum('amount');
        $balance           = $total_income - $total_expense;

        // Recent pending members (latest 5)
        $pending_members = User::where('role', User::MEMBER)
            ->where('status', User::PENDING)
            ->latest()
            ->take(5)
            ->get();

        // Recent activities: latest 5 events + latest 5 notices, merged and sorted
        $recent_events  = Event::latest()->take(5)->get()->map(function ($item) {
            $item->activity_type = 'event';
            return $item;
        });
        $recent_notices = Notice::latest()->take(5)->get()->map(function ($item) {
            $item->activity_type = 'notice';
            return $item;
        });

        $recent_activities = $recent_events->concat($recent_notices)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('admin.dashboard', compact(
            'total_members',
            'pending_approvals',
            'active_members',
            'events_count',
            'seminars_count',
            'notices_count',
            'total_income',
            'total_expense',
            'membership_income',
            'balance',
            'pending_members',
            'recent_activities'
        ));
    }

    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = $request->file('photo')->store('profiles', 'public');
        }

        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Password changed successfully.');
    }
}
