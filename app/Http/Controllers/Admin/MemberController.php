<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipApproval;
use App\Models\User;
use App\Services\MembershipService;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    protected MembershipService $membershipService;

    public function __construct(MembershipService $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    public function index(Request $request)
    {
        $query = User::where('role', User::MEMBER)->with('member');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.members.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('member');
        $payments  = $user->payments()->latest()->get();
        $approvals = $user->approvals()->with('approver')->latest()->get();

        return view('admin.members.show', compact('user', 'payments', 'approvals'));
    }

    public function updateStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => ['required', 'in:active,inactive,suspended,blocked'],
        ]);

        $user->update(['status' => $request->status]);

        return redirect()->route('admin.members.show', $user)
            ->with('success', 'Member status updated successfully.');
    }

    public function approvals()
    {
        $approvals = User::where('role', User::MEMBER)
            ->where('status', User::PENDING)
            ->whereHas('approvals', function ($q) {
                $q->where('status', 'pending')
                  ->where(function ($inner) {
                      $inner->where('approver_id', auth()->id())
                            ->orWhereNull('approver_id');
                  });
            })
            ->with(['member', 'approvals' => function ($q) {
                $q->where('status', 'pending');
            }])
            ->latest()
            ->get();

        return view('admin.members.approvals', compact('approvals'));
    }

    public function approve(Request $request, User $user)
    {
        $request->validate([
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->membershipService->approve($user, auth()->user(), $request->remarks ?? '');

        return redirect()->route('admin.members.approvals')
            ->with('success', 'Member approved successfully.');
    }

    public function reject(Request $request, User $user)
    {
        $request->validate([
            'remarks' => ['required', 'string', 'max:1000'],
        ]);

        $this->membershipService->reject($user, auth()->user(), $request->remarks);

        return redirect()->route('admin.members.approvals')
            ->with('success', 'Member application rejected.');
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:member,president,secretary,super_admin'],
        ]);

        // Prevent demoting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.members.show', $user)
            ->with('success', 'Role updated to ' . ucfirst(str_replace('_', ' ', $request->role)) . '.');
    }

    public function approvalHistory()
    {
        $approvals = MembershipApproval::with(['member', 'approver'])
            ->latest()
            ->paginate(20);

        return view('admin.members.approval-history', compact('approvals'));
    }
}
