<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Tells the shop's admins (with "manage customers") about a Contact page message.
 */
class NewContactMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly ContactMessage $message) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = $this->message;

        return (new MailMessage)
            ->subject("New message from {$message->senderName()}")
            ->greeting('New message from the Contact page')
            ->line("From: {$message->senderName()} ({$message->email})")
            ->line('“'.Str::limit(Str::squish($message->message), 500).'”')
            ->action('Read and reply', route('super_admin.messages.show', $message));
    }
}
