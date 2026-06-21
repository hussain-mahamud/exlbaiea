<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApprovalSetting;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function general()
    {
        $keys = [
            'contact_email', 'contact_phone', 'contact_address',
            'social_facebook', 'social_twitter', 'social_youtube',
            'site_logo',
            'about_history', 'about_mission', 'about_vision', 'about_objectives',
            'president_name', 'president_designation', 'president_photo', 'president_message',
            'secretary_name', 'secretary_designation', 'secretary_photo', 'secretary_message',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = Setting::getValue($key);
        }

        $adminUsers = User::whereIn('role', [
            User::SUPER_ADMIN, User::PRESIDENT, User::SECRETARY,
        ])->where('status', User::ACTIVE)->orderBy('name')->get();

        return view('admin.settings.general', compact('settings', 'adminUsers'));
    }

    public function updateGeneral(Request $request)
    {
        $request->validate([
            'contact_email'          => ['nullable', 'email', 'max:255'],
            'contact_phone'          => ['nullable', 'string', 'max:50'],
            'contact_address'        => ['nullable', 'string', 'max:500'],
            'social_facebook'        => ['nullable', 'url', 'max:500'],
            'social_twitter'         => ['nullable', 'url', 'max:500'],
            'social_youtube'         => ['nullable', 'url', 'max:500'],
            'about_history'          => ['nullable', 'string'],
            'about_mission'          => ['nullable', 'string'],
            'about_vision'           => ['nullable', 'string'],
            'about_objectives'       => ['nullable', 'string'],
            'president_name'         => ['nullable', 'string', 'max:255'],
            'president_designation'  => ['nullable', 'string', 'max:255'],
            'president_message'      => ['nullable', 'string'],
            'secretary_name'         => ['nullable', 'string', 'max:255'],
            'secretary_designation'  => ['nullable', 'string', 'max:255'],
            'secretary_message'      => ['nullable', 'string'],
            'site_logo'              => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'president_photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'secretary_photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $textKeys = [
            'contact_email', 'contact_phone', 'contact_address',
            'social_facebook', 'social_twitter', 'social_youtube',
            'about_history', 'about_mission', 'about_vision', 'about_objectives',
            'president_name', 'president_designation', 'president_message',
            'secretary_name', 'secretary_designation', 'secretary_message',
        ];

        foreach ($textKeys as $key) {
            Setting::setValue($key, $request->input($key));
        }

        $fileKeys = ['site_logo', 'president_photo', 'secretary_photo'];
        foreach ($fileKeys as $key) {
            if ($request->hasFile($key)) {
                $old = Setting::getValue($key);
                if ($old) Storage::disk('public')->delete($old);
                Setting::setValue($key, $request->file($key)->store('settings', 'public'));
            }
        }

        return redirect()->route('admin.settings.general')
            ->with('success', 'Settings updated successfully.');
    }

    public function approval()
    {
        $setting = ApprovalSetting::first() ?? new ApprovalSetting();
        $admins  = User::whereIn('role', [User::SUPER_ADMIN, User::PRESIDENT, User::SECRETARY])
            ->where('status', User::ACTIVE)
            ->orderBy('name')
            ->get();

        return view('admin.settings.approval', compact('setting', 'admins'));
    }

    public function updateApproval(Request $request)
    {
        $validated = $request->validate([
            'approval_levels'     => ['required', 'in:1,2'],
            'first_approver_id'   => ['required', 'exists:users,id'],
            'second_approver_id'  => ['nullable', 'exists:users,id'],
        ]);

        // second_approver_id is required when approval_levels == 2
        if ($validated['approval_levels'] == 2 && empty($validated['second_approver_id'])) {
            return redirect()->back()
                ->withErrors(['second_approver_id' => 'Second approver is required for two-level approval.'])
                ->withInput();
        }

        ApprovalSetting::updateOrCreate(
            ['id' => 1],
            [
                'approval_levels'    => $validated['approval_levels'],
                'first_approver_id'  => $validated['first_approver_id'],
                'second_approver_id' => $validated['second_approver_id'] ?? null,
            ]
        );

        return redirect()->route('admin.settings.approval')
            ->with('success', 'Approval settings updated successfully.');
    }
}
