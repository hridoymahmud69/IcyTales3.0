<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        // Totals are always recalculated here from the catalogue, never taken from the client.
        $summary = $this->cart->summary();

        if ($summary['items']->isEmpty()) {
            return to_route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($request, $summary) {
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

        return to_route('checkout.thank-you');
    }

    public function thankYou(): Response|RedirectResponse
    {
        $number = session('last_order_number');

        if (! $number) {
            return to_route('home');
        }

        return Inertia::render('Frontend/ThankYouPage', [
            'orderNumber' => $number,
        ]);
    }
}
