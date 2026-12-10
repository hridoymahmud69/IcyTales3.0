<?php

namespace App\Support;

use App\Models\Order;
use App\Notifications\NewOrderPlaced;
use App\Notifications\OrderConfirmation;
use Illuminate\Support\Facades\Notification;

/**
 * Emails for a new order: the admins who manage orders, and the customer's confirmation.
 * Cash-on-delivery orders send them at checkout; online orders once the payment is confirmed.
 */
class OrderNotifications
{
    public static function placed(Order $order): void
    {
        Notification::send(AdminRecipients::withPermission('manage orders'), new NewOrderPlaced($order));
        Notification::route('mail', $order->email)->notify(new OrderConfirmation($order));
    }
}
