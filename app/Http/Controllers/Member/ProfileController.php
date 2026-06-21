<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user   = auth()->user()->load('member');
        $member = $user->member;

        return view('member.profile.show', compact('user', 'member'));
    }

    public function edit()
    {
        $user   = auth()->user()->load('member');
        $member = $user->member;

        return view('member.profile.edit', compact('user', 'member'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'email'                => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'                => ['nullable', 'string', 'max:50'],
            'address'              => ['nullable', 'string', 'max:500'],
            'city'                 => ['nullable', 'string', 'max:100'],
            'country'              => ['nullable', 'string', 'max:100'],
            'profession'           => ['nullable', 'string', 'max:255'],
            'bird_animal_interest' => ['nullable', 'string'],
            'experience'           => ['nullable', 'string'],
            'profile_image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Update User
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // Update or create Member profile
        $memberData = $request->only([
            'phone', 'address', 'city', 'country',
            'profession', 'bird_animal_interest', 'experience',
        ]);

        if ($request->hasFile('profile_image')) {
            $member = $user->member;
            if ($member && $member->profile_image) {
                Storage::disk('public')->delete($member->profile_image);
            }
            $memberData['profile_image'] = $request->file('profile_image')->store('members/profiles', 'public');
        }

        $user->member()->updateOrCreate(
            ['user_id' => $user->id],
            $memberData
        );

        return redirect()->route('member.profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    public function changePasswordForm()
    {
        return view('member.profile.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'      => ['required', 'string'],
            'new_password'          => ['required', 'string', Password::min(8)->mixedCase()->numbers(), 'confirmed'],
            'new_password_confirmation' => ['required', 'string'],
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password is incorrect.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('member.profile.show')
            ->with('success', 'Password changed successfully.');
    }
}
