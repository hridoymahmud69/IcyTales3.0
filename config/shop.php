<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Storefront checkout settings
    |--------------------------------------------------------------------------
    */

    // Flat shipping fee added to every non-empty order (the design shows $20.00).
    'shipping_flat' => (float) env('SHOP_SHIPPING_FLAT', 20),

    // Products per page on the shop listing.
    'per_page' => 9,

    // Largest quantity of one cart line.
    'max_quantity' => 99,

    // Coupon emailed to new newsletter subscribers (seeded by CouponSeeder).
    'newsletter_coupon' => 'WELCOME10',

];
