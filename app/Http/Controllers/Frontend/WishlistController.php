<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\WishlistRequest;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    public function __construct(
        private readonly WishlistService $wishlist,
        private readonly CartService $cart,
    ) {}

    public function index(): Response
    {
        return Inertia::render('Frontend/WishlistPage', [
            'products' => $this->wishlist->items(ShopController::CARD_COLUMNS),
        ]);
    }

    /**
     * Heart buttons: add the product, or take it off when it is already saved.
     */
    public function toggle(WishlistRequest $request): RedirectResponse
    {
        $product = $request->product();

        $added = $this->wishlist->toggle($product);

        return back()->with('success', $added
            ? __(':name was added to your wishlist.', ['name' => $product->name])
            : __(':name was removed from your wishlist.', ['name' => $product->name]));
    }

    /**
     * Put a saved product in the cart (first colour and size, like the grid buttons)
     * and take it off the wishlist.
     */
    public function moveToCart(WishlistRequest $request): RedirectResponse
    {
        $product = $request->product();

        $this->cart->add($product, 1, $product->colorNames()[0] ?? null, $product->sizes[0] ?? null);
        $this->wishlist->remove($product);

        return back()->with('success', __(':name was moved to your cart.', ['name' => $product->name]));
    }
}
