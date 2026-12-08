<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AddToCartRequest;
use App\Http\Requests\Frontend\ApplyCouponRequest;
use App\Http\Requests\Frontend\UpdateCartRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): Response
    {
        return Inertia::render('Frontend/CartPage', [
            'cart' => $this->cart->summary(),
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $product = $request->product();

        // Grid "add to cart" buttons send no options: fall back to the first ones on offer.
        $color = $request->input('color') ?: ($product->colorNames()[0] ?? null);
        $size = $request->input('size') ?: ($product->sizes[0] ?? null);

        $this->cart->add($product, (int) $request->input('quantity', 1), $color, $size);

        return back()->with('success', "{$product->name} was added to your cart.");
    }

    public function update(UpdateCartRequest $request, string $line): RedirectResponse
    {
        abort_unless($this->cart->update($line, (int) $request->validated('quantity')), 404);

        return back();
    }

    public function destroy(string $line): RedirectResponse
    {
        abort_unless($this->cart->remove($line), 404);

        return back()->with('success', 'Item removed from your cart.');
    }

    public function applyCoupon(ApplyCouponRequest $request): RedirectResponse
    {
        $coupon = $request->coupon();
        $this->cart->applyCoupon($coupon);

        return back()->with('success', "Coupon {$coupon->code} applied: {$coupon->label()}.");
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }
}
