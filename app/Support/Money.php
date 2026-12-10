<?php

namespace App\Support;

/**
 * Shop prices as text: "৳1,250.00". The currency is set in config/shop.php
 * (keep resources/js/Composables/money.js in step with it).
 */
class Money
{
    public static function symbol(): string
    {
        return (string) config('shop.currency_symbol', '৳');
    }

    public static function code(): string
    {
        return (string) config('shop.currency', 'BDT');
    }

    public static function format(float|int|string|null $value): string
    {
        return static::symbol().number_format((float) $value, 2);
    }
}
