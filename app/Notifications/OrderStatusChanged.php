<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Site;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Customer email when an admin moves their order to a new status (opt-in per change).
 * Sent on demand: Notification::route('mail', $order->email).
 */
class OrderStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        $shop = Site::name();

        $lines = match ($order->status) {
            Order::STATUS_PROCESSING => ['We are preparing your order now. We will be in touch when it is on its way.'],
            Order::STATUS_COMPLETED => ['Your order has been delivered. We hope you enjoy every scoop!', "Thanks for choosing {$shop}."],
            Order::STATUS_CANCELLED => ['Your order has been cancelled and nothing is owed.', 'If this is unexpected, just reply to this email.'],
            default => ['Your order is waiting to be processed.'],
        };

        $mail = (new MailMessage)
            ->subject("Your {$shop} order {$order->number} is ".strtolower(Order::STATUSES[$order->status] ?? $order->status))
            ->greeting("Hi {$order->first_name},")
            ->line("Order **{$order->number}** is now **".(Order::STATUSES[$order->status] ?? $order->status).'**.');

        foreach ($lines as $line) {
            $mail->line($line);
        }

        return $mail->salutation("The {$shop} team");
    }
}
