<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use App\Models\MembershipPayment;
use App\Models\MembershipApproval;
use App\Models\ApprovalSetting;
use App\Notifications\MemberRegisteredNotification;
use App\Services\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function __construct(protected MembershipService $membershipService) {}

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => 'required|email|unique:users,email',
            'password'             => 'required|min:8|confirmed',
            'phone'                => 'nullable|string|max:20',
            'date_of_birth'        => 'nullable|date|before:today',
            'address'              => 'nullable|string|max:500',
            'city'                 => 'nullable|string|max:100',
            'country'              => 'nullable|string|max:100',
            'profession'           => 'nullable|string|max:255',
            'membership_type'      => 'required|in:general,lifetime,honorary',
            'bird_animal_interest' => 'nullable|string|max:1000',
            'experience'           => 'nullable|string|max:1000',
            'notes'                => 'nullable|string|max:1000',
            'profile_image'        => 'nullable|image|max:2048',
            'identity_document'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            // Optional payment
            'pay_now'              => 'nullable|boolean',
            'amount'               => 'required_if:pay_now,1|nullable|numeric|min:1',
            'payment_method'       => 'required_if:pay_now,1|nullable|string',
            'transaction_id'       => 'nullable|string|max:255',
            'payment_proof'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'payment_date'         => 'required_if:pay_now,1|nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            $profileImagePath = null;
            if ($request->hasFile('profile_image')) {
                $profileImagePath = $request->file('profile_image')->store('members/photos', 'public');
            }

            $idDocPath = null;
            if ($request->hasFile('identity_document')) {
                $idDocPath = $request->file('identity_document')->store('members/documents', 'public');
            }

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => User::MEMBER,
                'status'   => User::PENDING,
            ]);

            Member::create([
                'user_id'              => $user->id,
                'phone'                => $request->phone,
                'date_of_birth'        => $request->date_of_birth,
                'address'              => $request->address,
                'city'                 => $request->city,
                'country'              => $request->country ?? 'Bangladesh',
                'profession'           => $request->profession,
                'membership_type'      => $request->membership_type,
                'bird_animal_interest' => $request->bird_animal_interest,
                'experience'           => $request->experience,
                'notes'                => $request->notes,
                'profile_image'        => $profileImagePath,
                'identity_document'    => $idDocPath,
            ]);

            if ($request->pay_now) {
                $proofPath = null;
                if ($request->hasFile('payment_proof')) {
                    $proofPath = $request->file('payment_proof')->store('payments/proofs', 'public');
                }

                MembershipPayment::create([
                    'user_id'        => $user->id,
                    'amount'         => $request->amount,
                    'payment_method' => $request->payment_method,
                    'transaction_id' => $request->transaction_id,
                    'payment_proof'  => $proofPath,
                    'payment_date'   => $request->payment_date,
                    'status'         => 'pending',
                ]);
            }

            // Create initial approval record
            $settings = ApprovalSetting::first();
            MembershipApproval::create([
                'member_id'      => $user->id,
                'approver_id'    => $settings?->first_approver_id,
                'approval_level' => 1,
                'status'         => 'pending',
            ]);

            // Notify approvers
            try {
                if ($settings?->first_approver_id) {
                    $approver = User::find($settings->first_approver_id);
                    $approver?->notify(new MemberRegisteredNotification($user));
                }
            } catch (\Exception $e) {
                // Non-critical
            }
        });

        return redirect()->route('login')->with('success',
            'Registration successful! Your membership is pending approval. You will be notified once approved.'
        );
    }
}
