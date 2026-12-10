<?php

namespace App\Services;

use App\Exceptions\PaymentGatewayException;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * SSLCommerz hosted checkout (API v4): start a payment session, then confirm every
 * callback with the validation API. Callback data alone is never trusted.
 */
class SslCommerzService
{
    /**
     * Credentials are set (SSLCOMMERZ_STORE_ID / SSLCOMMERZ_STORE_PASSWORD in .env).
     */
    public function isConfigured(): bool
    {
        return filled(config('services.sslcommerz.store_id')) && filled(config('services.sslcommerz.store_password'));
    }

    public function newTransactionId(Order $order): string
    {
        return $order->number.'-'.Str::upper(Str::random(8));
    }

    /**
     * Open a payment session for the order and return the gateway page to send the customer to.
     *
     * @throws PaymentGatewayException
     */
    public function startPayment(Order $order): string
    {
        $order->loadMissing('items');

        try {
            $response = Http::asForm()->timeout(30)->post($this->baseUrl().'/gwprocess/v4/api.php', [
                ...$this->credentials(),
                'total_amount' => number_format((float) $order->total, 2, '.', ''),
                'currency' => Money::code(),
                'tran_id' => $order->transaction_id,
                'success_url' => route('payment.sslcommerz.success'),
                'fail_url' => route('payment.sslcommerz.fail'),
                'cancel_url' => route('payment.sslcommerz.cancel'),
                'ipn_url' => route('payment.sslcommerz.ipn'),
                'cus_name' => $order->customerName(),
                'cus_email' => $order->email,
                'cus_phone' => $order->phone,
                'cus_add1' => $order->address,
                'cus_city' => $order->city,
                'cus_state' => $order->state,
                'cus_postcode' => $order->postcode,
                'cus_country' => $order->country,
                'shipping_method' => 'NO',
                'num_of_item' => $order->items->sum('quantity'),
                'product_name' => Str::limit($order->items->pluck('product_name')->implode(', '), 250),
                'product_category' => 'Ice cream',
                'product_profile' => 'physical-goods',
                'value_a' => $order->number,
            ]);
        } catch (ConnectionException $e) {
            throw new PaymentGatewayException('The payment gateway could not be reached.', previous: $e);
        }

        $url = $response->json('GatewayPageURL');
        if ($response->json('status') !== 'SUCCESS' || ! filled($url)) {
            Log::warning('SSLCommerz refused a payment session', [
                'order' => $order->number,
                'reason' => $response->json('failedreason') ?? $response->status(),
            ]);

            throw new PaymentGatewayException((string) ($response->json('failedreason') ?: 'The payment gateway refused the payment.'));
        }

        return $url;
    }

    /**
     * Confirm a callback with the validation API. Returns the gateway's record of the payment
     * when it is a valid, complete payment of exactly this order's total; otherwise null.
     *
     * @return array<string, mixed>|null
     */
    public function confirm(Order $order, ?string $valId): ?array
    {
        if (! filled($valId)) {
            return null;
        }

        try {
            $payment = Http::timeout(30)->get($this->baseUrl().'/validator/api/validationserverAPI.php', [
                'val_id' => $valId,
                'store_id' => config('services.sslcommerz.store_id'),
                'store_passwd' => config('services.sslcommerz.store_password'),
                'v' => 1,
                'format' => 'json',
            ])->json();
        } catch (ConnectionException) {
            return null;
        }

        $valid = is_array($payment)
            && in_array($payment['status'] ?? null, ['VALID', 'VALIDATED'], true)
            && ($payment['tran_id'] ?? null) === $order->transaction_id
            && strtoupper((string) ($payment['currency_type'] ?? $payment['currency'] ?? '')) === Money::code()
            && round((float) ($payment['currency_amount'] ?? $payment['amount'] ?? 0), 2) === round((float) $order->total, 2);

        if (! $valid) {
            Log::warning('SSLCommerz payment did not validate', [
                'order' => $order->number,
                'status' => $payment['status'] ?? null,
            ]);

            return null;
        }

        return $payment;
    }

    private function baseUrl(): string
    {
        return config('services.sslcommerz.sandbox', true)
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    /**
     * @return array{store_id: mixed, store_passwd: mixed}
     */
    private function credentials(): array
    {
        return [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
        ];
    }
}
