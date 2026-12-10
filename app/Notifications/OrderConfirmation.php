<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Money;
use App\Support\Site;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * "We've received your order": sent to the customer when the order is placed.
 */
class OrderConfirmation extends Notification implements ShouldQueue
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
        $shop = Site::name();
        $money = fn ($value) => Money::format($value);

        $mail = (new MailMessage)
            ->subject("Your {$shop} order {$order->number} is confirmed")
            ->greeting("Hi {$order->first_name},")
            ->line("Thank you for your order! We have received order **{$order->number}** and will start preparing it soon.");

        foreach ($order->items as $item) {
            $options = collect([$item->color, $item->size])->filter()->implode(', ');
            $mail->line("- {$item->quantity} × {$item->product_name}".($options ? " ({$options})" : '').": {$money($item->line_total)}");
        }

        $mail->line("Subtotal: {$money($order->subtotal)}");
        if ((float) $order->discount > 0) {
            $mail->line('Discount'.($order->coupon_code ? " ({$order->coupon_code})" : '').": −{$money($order->discount)}");
        }

        return $mail
            ->line('Shipping: '.((float) $order->shipping > 0 ? $money($order->shipping) : 'Free'))
            ->line("**Total: {$money($order->total)}**")
            ->line($order->isPaid()
                ? "Payment: paid online ({$money($order->total)} received, transaction {$order->transaction_id})."
                : 'Payment: cash on delivery. '.Site::get('store.cod_instructions', ''))
            ->line("Delivering to: {$order->address}, {$order->city} {$order->postcode}, {$order->country}")
            ->line('We will email you again when the status of your order changes. Questions? Just reply to this email.')
            ->salutation("The {$shop} team");
    }
}
