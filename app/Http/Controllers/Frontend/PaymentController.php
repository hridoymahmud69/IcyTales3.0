<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\SslCommerzService;
use App\Support\OrderNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * SSLCommerz posts back here from its own site, so these routes run without the session,
 * CSRF check or Inertia (a cross-site POST carries no session cookie, and starting a new
 * session would log the customer out of theirs). The order is found by its transaction id,
 * every "success" is confirmed with the validation API, and the customer is then sent to
 * checkout.payment-result, a normal page where their session is back.
 */
class PaymentController extends Controller
{
    public function __construct(private readonly SslCommerzService $gateway) {}

    public function success(Request $request): RedirectResponse
    {
        if ($order = $this->order($request)) {
            $this->confirm($order, $request->input('val_id'));
        }

        return to_route('checkout.payment-result');
    }

    public function fail(Request $request): RedirectResponse
    {
        $this->order($request)?->abandonPayment(Order::PAYMENT_FAILED);

        return to_route('checkout.payment-result');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $this->order($request)?->abandonPayment(Order::PAYMENT_CANCELLED);

        return to_route('checkout.payment-result');
    }

    /**
     * Instant Payment Notification: SSLCommerz's server-to-server call, which also covers a
     * customer who closes the browser before returning. Needs a public URL (not local dev).
     */
    public function ipn(Request $request): Response
    {
        $order = $this->order($request);

        match ($order ? strtoupper((string) $request->input('status')) : null) {
            'VALID', 'VALIDATED' => $this->confirm($order, $request->input('val_id')),
            'FAILED' => $order->abandonPayment(Order::PAYMENT_FAILED),
            'CANCELLED' => $order->abandonPayment(Order::PAYMENT_CANCELLED),
            default => null,
        };

        return response('OK');
    }

    private function order(Request $request): ?Order
    {
        $transactionId = $request->input('tran_id');

        return is_string($transactionId) && $transactionId !== ''
            ? Order::where('payment_method', Order::PAYMENT_ONLINE)->where('transaction_id', $transactionId)->first()
            : null;
    }

    private function confirm(Order $order, mixed $valId): void
    {
        if ($order->isPaid()) {
            return;
        }

        $payment = $this->gateway->confirm($order, is_string($valId) ? $valId : null);

        if ($payment && $order->markPaid($payment)) {
            OrderNotifications::placed($order);
        }
    }
}
