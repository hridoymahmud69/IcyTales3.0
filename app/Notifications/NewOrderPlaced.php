<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells the shop's admins (with "manage orders") that a customer placed an order.
 */
class NewOrderPlaced extends Notification implements ShouldQueue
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
        $order = $this->order->loadMissing('items');

        $mail = (new MailMessage)
            ->subject("New order {$order->number}: $".number_format((float) $order->total, 2))
            ->greeting('New order received')
            ->line("{$order->customerName()} ({$order->email}) placed order **{$order->number}**, cash on delivery.");

        foreach ($order->items as $item) {
            $mail->line("- {$item->quantity} × {$item->product_name}: $".number_format((float) $item->line_total, 2));
        }

        return $mail
            ->line('**Total: $'.number_format((float) $order->total, 2).'**'.($order->coupon_code ? " (coupon {$order->coupon_code})" : ''))
            ->line("Deliver to: {$order->address}, {$order->city} {$order->postcode}, {$order->country}")
            ->action('Open the order', route('super_admin.orders.show', $order));
    }
}
