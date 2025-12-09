<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;
    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // Can add ['mail', 'database', 'broadcast', etc.]
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Welcome to Our App!')
            ->greeting('Hello ' . $this->user->name . '!')
            ->line('Thanks for joining our platform.')
            ->action('Go to Dashboard', url('/dashboard'))
            ->line('We’re happy to have you on board!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'Welcome, ' . $this->user->name . '!',
            'url' => url('/dashboard'),
        ];
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
