<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $member) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Membership Approved — Welcome to EXLBAIEA!')
            ->greeting("Dear {$this->member->name},")
            ->line('Congratulations! Your membership application has been **approved**.')
            ->line('You can now log in to the member portal and access all society resources.')
            ->action('Login to Member Portal', route('login'))
            ->line('Welcome to the Exotic Birds and Animal Import Export Society!')
            ->salutation('EXLBAIEA Team');
    }
}
