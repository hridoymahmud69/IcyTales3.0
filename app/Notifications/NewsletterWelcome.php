<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Symfony\Component\Mime\Email;

/**
 * Welcome email for new newsletter subscribers, carrying the first-order coupon.
 * Sent on demand (subscribers are not users): Notification::route('mail', $email).
 */
class NewsletterWelcome extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly string $couponCode,
        public readonly string $unsubscribeUrl,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to IcyTales: here is 10% off your first order')
            ->greeting('Welcome to IcyTales!')
            ->line('Thanks for joining our newsletter. You will be the first to hear about new flavours, seasonal specials and exclusive offers.')
            ->line("Use code **{$this->couponCode}** at checkout to get 10% off your first order.")
            ->action('Start Shopping', route('shop.index'))
            ->line('See you at the freezer!')
            ->salutation("The IcyTales team\n\n[Unsubscribe from our newsletter]({$this->unsubscribeUrl})")
            // Lets mail apps show their own "Unsubscribe" button.
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader('List-Unsubscribe', "<{$this->unsubscribeUrl}>");
            });
    }
}
