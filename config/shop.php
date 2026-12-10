<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Storefront checkout settings
    |--------------------------------------------------------------------------
    */

    // Currency of every price, cart, order and online payment (SSLCommerz settles in BDT).
    // The storefront's money() helper (resources/js/Composables/money.js) uses the same symbol.
    'currency' => 'BDT',
    'currency_symbol' => '৳',

    // Flat shipping fee added to every non-empty order (the design shows 20.00).
    'shipping_flat' => (float) env('SHOP_SHIPPING_FLAT', 20),

    // Products per page on the shop listing.
    'per_page' => 9,

    // Largest quantity of one cart line.
    'max_quantity' => 99,

    // Coupon advertised by the "Summer Special" banner (Home + Special Offers). The banner
    // reads its amount from this coupon and hides itself while the coupon is not redeemable.
    'promo_coupon' => env('SHOP_PROMO_COUPON', 'SUMMER50'),

    // Coupon emailed to new newsletter subscribers (seeded by CouponSeeder).
    'newsletter_coupon' => 'WELCOME10',

];
