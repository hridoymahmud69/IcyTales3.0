<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\PaymentGatewayException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Coupon;
use App\Models\Order;
use App\Services\CartService;
use App\Services\SslCommerzService;
use App\Support\OrderNotifications;
use App\Support\PaymentMethods;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class CheckoutController extends Controller
{
    /** Checkout fields refilled after an online payment that did not go through. */
    private const PREFILL = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state', 'postcode', 'country', 'notes'];

    public function __construct(private readonly CartService $cart) {}

    public function index(): Response|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return to_route('cart.index')->with('error', 'Your cart is empty.');
        }

        return Inertia::render('Frontend/CheckoutPage', [
            'cart' => $this->cart->summary(),
            'defaultCountry' => Site::get('store.default_country', 'Australia'),
            'codInstructions' => Site::get('store.cod_instructions'),
            'onlineInstructions' => Site::get('store.online_payment_instructions'),
            'paymentMethods' => PaymentMethods::available(),
            // Details from an online payment that did not go through, so they need not be typed again.
            'prefill' => session('checkout_prefill'),
        ]);
    }

    public function store(CheckoutRequest $request, SslCommerzService $gateway): RedirectResponse|HttpResponse
    {
        // Read before summary(): it silently drops a coupon that is no longer redeemable.
        $appliedCode = $this->cart->couponCode();

        // Totals are always recalculated here from the catalogue, never taken from the client.
        $summary = $this->cart->summary();

        if ($summary['items']->isEmpty()) {
            return to_route('cart.index')->with('error', 'Your cart is empty.');
        }

        if ($appliedCode && ! $summary['coupon']) {
            $this->rejectCoupon("Coupon {$appliedCode} is no longer available, so we removed it. Please check your new total and place the order again.");
        }

        $online = $request->validated('payment_method') === Order::PAYMENT_ONLINE;

        $order = DB::transaction(function () use ($request, $summary, $online, $gateway) {
            if ($summary['coupon']) {
                // Locked so two checkouts cannot both take the last use.
                $coupon = Coupon::where('code', $summary['coupon']['code'])->lockForUpdate()->first();

                if (! $coupon || $coupon->isUsedUp()) {
                    $this->rejectCoupon("Coupon {$summary['coupon']['code']} has just been used up, so we removed it. Please check your new total and place the order again.");
                }

                if ($coupon->alreadyUsedBy($request->validated('email'))) {
                    $this->rejectCoupon("You have already used coupon {$coupon->code}, so we removed it. Please check your new total and place the order again.");
                }
            }

            $order = Order::create([
                ...$request->validated(),
                'number' => Order::generateNumber(),
                'user_id' => $request->user('web')?->id,
                'status' => Order::STATUS_PENDING,
                'payment_status' => $online ? Order::PAYMENT_PENDING : Order::PAYMENT_UNPAID,
                'coupon_code' => $summary['coupon']['code'] ?? null,
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'shipping' => $summary['shipping'],
                'total' => $summary['total'],
            ]);

            $order->items()->createMany($summary['items']->map(fn (array $line) => [
                'product_id' => $line['product']['id'],
                'product_name' => $line['product']['name'],
                'product_image' => $line['product']['image'],
                'color' => $line['color'],
                'size' => $line['size'],
                'unit_price' => $line['unit_price'],
                'quantity' => $line['quantity'],
                'line_total' => $line['line_total'],
            ])->all());

            if ($online) {
                $order->update(['transaction_id' => $gateway->newTransactionId($order)]);
            }

            return $order;
        });

        if ($online) {
            return $this->startOnlinePayment($order, $gateway);
        }

        $this->cart->clear();
        session()->put('last_order_number', $order->number);

        OrderNotifications::placed($order);

        return to_route('checkout.thank-you');
    }

    /**
     * Send the customer to SSLCommerz. The cart stays until the payment is confirmed, so a
     * failed or cancelled payment brings them back to checkout with everything still in it.
     */
    private function startOnlinePayment(Order $order, SslCommerzService $gateway): RedirectResponse|HttpResponse
    {
        try {
            $url = $gateway->startPayment($order);
        } catch (PaymentGatewayException) {
            $order->abandonPayment(Order::PAYMENT_FAILED);

            return to_route('checkout.index')->with('error', 'We could not start the online payment. Please try again, or choose cash on delivery.');
        }

        session()->put('payment_order_number', $order->number);

        // A full-page visit: the gateway is another site.
        return Inertia::location($url);
    }

    /**
     * Where the customer lands after SSLCommerz (via PaymentController's callbacks).
     */
    public function paymentResult(): RedirectResponse
    {
        $order = Order::where('number', session('payment_order_number'))->first();

        if (! $order) {
            return to_route('cart.index');
        }

        if ($order->isPaid()) {
            session()->forget('payment_order_number');
            $this->cart->clear();
            session()->put('last_order_number', $order->number);

            return to_route('checkout.thank-you');
        }

        if ($order->payment_status === Order::PAYMENT_PENDING) {
            // The gateway said "success" but validation has not confirmed it (yet).
            session()->flash('checkout_prefill', $order->only(self::PREFILL));

            return to_route('checkout.index')->with('error', "We have not received confirmation of the payment for order {$order->number} yet. If money was taken, please contact us before paying again.");
        }

        session()->forget('payment_order_number');
        session()->flash('checkout_prefill', $order->only(self::PREFILL));

        return to_route('checkout.index')->with('error', $order->payment_status === Order::PAYMENT_CANCELLED
            ? 'You cancelled the payment. Your cart is still here whenever you are ready.'
            : 'The payment did not go through. Please try again, or choose another payment method.');
    }

    /**
     * Drop the cart's coupon and send the visitor back to checkout with the reason. A
     * validation error (not a redirect with flash) keeps what they typed in the form.
     */
    private function rejectCoupon(string $message): never
    {
        $this->cart->removeCoupon();

        throw ValidationException::withMessages(['coupon' => $message]);
    }

    public function thankYou(): Response|RedirectResponse
    {
        $number = session('last_order_number');

        if (! $number) {
            return to_route('home');
        }

        return Inertia::render('Frontend/ThankYouPage', [
            'orderNumber' => $number,
            'content' => Site::page('thank_you'),
        ]);
    }
}
