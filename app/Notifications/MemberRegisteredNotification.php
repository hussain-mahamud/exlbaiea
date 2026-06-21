<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberRegisteredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $newMember) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Membership Application — EXLBAIEA')
            ->greeting('Hello!')
            ->line("A new membership application has been submitted.")
            ->line("**Name:** {$this->newMember->name}")
            ->line("**Email:** {$this->newMember->email}")
            ->action('Review Application', route('admin.members.show', $this->newMember))
            ->line('Please review and take action on this application.')
            ->salutation('EXLBAIEA Admin System');
    }
}
