<?php

namespace App\Support;

use App\Models\Order;
use App\Services\SslCommerzService;

/**
 * The payment methods checkout offers (Site settings > Store). Cash on delivery is the
 * fallback, so checkout always has at least one method.
 */
class PaymentMethods
{
    /**
     * @return list<string>
     */
    public static function available(): array
    {
        $methods = [];

        if (Site::get('store.cod_enabled', true)) {
            $methods[] = Order::PAYMENT_COD;
        }

        if (Site::get('store.online_payment_enabled', true) && app(SslCommerzService::class)->isConfigured()) {
            $methods[] = Order::PAYMENT_ONLINE;
        }

        return $methods ?: [Order::PAYMENT_COD];
    }
}
