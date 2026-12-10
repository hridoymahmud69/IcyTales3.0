<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Coupon;
use App\Models\Order;
use App\Notifications\NewOrderPlaced;
use App\Notifications\OrderConfirmation;
use App\Services\CartService;
use App\Support\AdminRecipients;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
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
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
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

        $order = DB::transaction(function () use ($request, $summary) {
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

            return $order;
        });

        $this->cart->clear();
        session()->put('last_order_number', $order->number);

        Notification::send(AdminRecipients::withPermission('manage orders'), new NewOrderPlaced($order));
        Notification::route('mail', $order->email)->notify(new OrderConfirmation($order));

        return to_route('checkout.thank-you');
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
