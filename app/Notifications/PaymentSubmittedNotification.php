<?php

namespace App\Notifications;

use App\Models\MembershipPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public MembershipPayment $payment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Payment Submitted — EXLBAIEA')
            ->greeting("Dear {$notifiable->name},")
            ->line('Your payment has been submitted and is under review.')
            ->line("**Amount:** ৳" . number_format($this->payment->amount, 2))
            ->line("**Method:** " . ucfirst(str_replace('_', ' ', $this->payment->payment_method)))
            ->line("**Date:** " . $this->payment->payment_date->format('d M Y'))
            ->line('You will be notified once the payment is verified.')
            ->action('View Payments', route('member.payments'))
            ->salutation('EXLBAIEA Team');
    }
}
