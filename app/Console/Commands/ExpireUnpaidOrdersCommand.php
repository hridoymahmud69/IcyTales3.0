<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('orders:expire-unpaid')]
#[Description('Cancel online orders whose payment was never completed (frees their coupon use)')]
class ExpireUnpaidOrdersCommand extends Command
{
    public function handle(): int
    {
        $cutoff = now()->subMinutes(config('services.sslcommerz.expire_after_minutes', 60));
        $expired = 0;

        Order::awaitingPayment()->where('created_at', '<', $cutoff)->each(function (Order $order) use (&$expired) {
            $order->abandonPayment(Order::PAYMENT_CANCELLED);
            $expired++;
        });

        $this->info("Cancelled {$expired} unpaid online ".str('order')->plural($expired).'.');

        return self::SUCCESS;
    }
}
