<?php

namespace App\Notifications;

use App\Support\Site;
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

    /**
     * @param  ?string  $couponCode  welcome coupon (Site settings > Store), if one is set and usable
     * @param  ?string  $couponBadge  its amount, e.g. "10%" or "৳50"
     */
    public function __construct(
        public readonly string $unsubscribeUrl,
        public readonly ?string $couponCode = null,
        public readonly ?string $couponBadge = null,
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
        $shop = Site::name();

        $mail = (new MailMessage)
            ->subject($this->couponCode
                ? "Welcome to {$shop}: here is {$this->couponBadge} off your first order"
                : "Welcome to {$shop}!")
            ->greeting("Welcome to {$shop}!")
            ->line('Thanks for joining our newsletter. You will be the first to hear about new flavours, seasonal specials and exclusive offers.');

        if ($this->couponCode) {
            $mail->line("Use code **{$this->couponCode}** at checkout to get {$this->couponBadge} off your first order.");
        }

        return $mail
            ->action('Start Shopping', route('shop.index'))
            ->line('See you at the freezer!')
            ->salutation("The {$shop} team\n\n[Unsubscribe from our newsletter]({$this->unsubscribeUrl})")
            // Lets mail apps show their own "Unsubscribe" button.
            ->withSymfonyMessage(function (Email $message) {
                $message->getHeaders()->addTextHeader('List-Unsubscribe', "<{$this->unsubscribeUrl}>");
            });
    }
}
