<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Welcome to Our Platform')
                    ->greeting('Hello!')
                    ->line('Thank you for registering on our platform.')
                    ->line('We are excited to have you on board.')
                    ->action('Go to Dashboard', url('/'))
                    ->line('If you have any questions, feel free to reply to this email.');
    }
}
