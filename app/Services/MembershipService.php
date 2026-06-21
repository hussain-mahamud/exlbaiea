<?php

namespace App\Services;

use App\Models\ApprovalSetting;
use App\Models\MembershipApproval;
use App\Models\User;
use App\Notifications\MemberApprovedNotification;
use App\Notifications\MemberRejectedNotification;

class MembershipService
{
    public function approve(User $member, User $approver, string $remarks = ''): bool
    {
        $settings = ApprovalSetting::first();
        $levels   = $settings?->approval_levels ?? 1;

        $currentApproval = MembershipApproval::where('member_id', $member->id)
            ->where('approver_id', $approver->id)
            ->where('status', 'pending')
            ->first();

        if (!$currentApproval) {
            return false;
        }

        $currentApproval->update([
            'status'      => 'approved',
            'remarks'     => $remarks,
            'approved_at' => now(),
        ]);

        if ($levels == 2 && $currentApproval->approval_level == 1) {
            // Need second approval
            MembershipApproval::create([
                'member_id'      => $member->id,
                'approver_id'    => $settings->second_approver_id,
                'approval_level' => 2,
                'status'         => 'pending',
            ]);

            return true;
        }

        // Fully approved
        $member->update(['status' => User::ACTIVE]);

        try {
            $member->notify(new MemberApprovedNotification($member));
        } catch (\Exception $e) {
            // Non-critical
        }

        return true;
    }

    public function reject(User $member, User $approver, string $remarks = ''): bool
    {
        $approval = MembershipApproval::where('member_id', $member->id)
            ->where('approver_id', $approver->id)
            ->where('status', 'pending')
            ->first();

        if (!$approval) {
            return false;
        }

        $approval->update([
            'status'      => 'rejected',
            'remarks'     => $remarks,
            'rejected_at' => now(),
        ]);

        $member->update(['status' => User::INACTIVE]);

        try {
            $member->notify(new MemberRejectedNotification($member, $remarks));
        } catch (\Exception $e) {
            // Non-critical
        }

        return true;
    }
}
