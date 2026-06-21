<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $member, public string $remarks = '') {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Membership Application Update — EXLBAIEA')
            ->greeting("Dear {$this->member->name},")
            ->line('We regret to inform you that your membership application has not been approved at this time.');

        if ($this->remarks) {
            $mail->line("**Reason:** {$this->remarks}");
        }

        return $mail
            ->line('If you believe this is an error or wish to re-apply, please contact our office.')
            ->action('Contact Us', route('public.contact'))
            ->salutation('EXLBAIEA Team');
    }
}
