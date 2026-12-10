<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Online payments at checkout. Set the store credentials in .env only (never commit them).
    'sslcommerz' => [
        'store_id' => env('SSLCOMMERZ_STORE_ID'),
        'store_password' => env('SSLCOMMERZ_STORE_PASSWORD'),
        // true: sandbox.sslcommerz.com (test cards); false: the live gateway.
        'sandbox' => (bool) env('SSLCOMMERZ_SANDBOX', true),
        // Unpaid online orders are cancelled after this many minutes (frees their coupon).
        'expire_after_minutes' => (int) env('SSLCOMMERZ_EXPIRE_MINUTES', 60),
    ],

    'stripe' => [
        'key' => env('STRIPE_PUBLIC_KEY'),
        'currency' => 'EUR',
        'secret' => env('STRIPE_SECRET_KEY'),
        'frontend_url' => env('STRIPE_FRONTEND_URL'),
    ],

];
