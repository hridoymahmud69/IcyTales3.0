<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Support\Site;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Session-backed shopping cart.
 *
 * Session shape:
 *   cart        => [lineKey => ['product_id' => int, 'quantity' => int, 'color' => ?string, 'size' => ?string]]
 *   cart_coupon => ?string (coupon code)
 *
 * Prices are never stored in the session: they are always read from the catalogue.
 */
class CartService
{
    private const KEY = 'cart';

    private const COUPON_KEY = 'cart_coupon';

    /**
     * @return array<string, array{product_id: int, quantity: int, color: ?string, size: ?string}>
     */
    public function raw(): array
    {
        $cart = session(self::KEY, []);

        return is_array($cart) ? $cart : [];
    }

    public function count(): int
    {
        return (int) array_sum(array_column($this->raw(), 'quantity'));
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    public static function lineKey(int $productId, ?string $color, ?string $size): string
    {
        return collect([$productId, $color, $size])
            ->filter(fn ($part) => $part !== null && $part !== '')
            ->map(fn ($part) => Str::slug((string) $part))
            ->implode('-');
    }

    public function add(Product $product, int $quantity, ?string $color = null, ?string $size = null): void
    {
        $cart = $this->raw();
        $key = self::lineKey($product->id, $color, $size);
        $current = $cart[$key]['quantity'] ?? 0;

        $cart[$key] = [
            'product_id' => $product->id,
            'quantity' => $this->clamp($current + $quantity),
            'color' => $color,
            'size' => $size,
        ];

        session()->put(self::KEY, $cart);
    }

    public function update(string $key, int $quantity): bool
    {
        $cart = $this->raw();
        if (! isset($cart[$key])) {
            return false;
        }

        $cart[$key]['quantity'] = $this->clamp($quantity);
        session()->put(self::KEY, $cart);

        return true;
    }

    public function remove(string $key): bool
    {
        $cart = $this->raw();
        if (! isset($cart[$key])) {
            return false;
        }

        unset($cart[$key]);
        session()->put(self::KEY, $cart);

        return true;
    }

    public function clear(): void
    {
        session()->forget([self::KEY, self::COUPON_KEY]);
    }

    /**
     * Cart lines joined with live catalogue data. Lines whose product no longer
     * exists or was switched off by the admin are dropped from the session.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function lines(): Collection
    {
        $cart = $this->raw();
        if ($cart === []) {
            return collect();
        }

        $products = Product::active()->whereIn('id', array_column($cart, 'product_id'))
            ->get(['id', 'name', 'slug', 'price', 'image', 'card_color'])
            ->keyBy('id');

        $stale = array_keys(array_filter($cart, fn ($line) => ! $products->has($line['product_id'])));
        if ($stale !== []) {
            session()->put(self::KEY, array_diff_key($cart, array_flip($stale)));
        }

        return collect($cart)
            ->filter(fn ($line) => $products->has($line['product_id']))
            ->map(function (array $line, string $key) use ($products) {
                $product = $products[$line['product_id']];
                $unit = (float) $product->price;

                return [
                    'key' => $key,
                    'product' => $product->only(['id', 'name', 'slug', 'image', 'card_color']),
                    'color' => $line['color'],
                    'size' => $line['size'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $unit,
                    'line_total' => round($unit * $line['quantity'], 2),
                ];
            })
            ->values();
    }

    public function applyCoupon(Coupon $coupon): void
    {
        session()->put(self::COUPON_KEY, $coupon->code);
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    /**
     * The code the visitor applied, whether or not it is still redeemable.
     */
    public function couponCode(): ?string
    {
        return session(self::COUPON_KEY);
    }

    /**
     * The applied coupon, if it is still redeemable.
     */
    public function coupon(): ?Coupon
    {
        $code = session(self::COUPON_KEY);
        if (! $code) {
            return null;
        }

        $coupon = Coupon::findRedeemable($code);
        if (! $coupon) {
            $this->removeCoupon();
        }

        return $coupon;
    }

    /**
     * Everything the cart / checkout pages need, with server-side totals.
     *
     * @return array{items: Collection, count: int, subtotal: float, discount: float, shipping: float, total: float, coupon: ?array}
     */
    public function summary(): array
    {
        $items = $this->lines();
        $subtotal = round($items->sum('line_total'), 2);
        $coupon = $this->coupon();
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0.0;
        $shipping = $items->isEmpty() ? 0.0 : (float) Site::get('store.shipping_flat', config('shop.shipping_flat'));

        return [
            'items' => $items,
            'count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => round($subtotal - $discount + $shipping, 2),
            'coupon' => $coupon ? [
                'code' => $coupon->code,
                'label' => $coupon->label(),
                'applies' => $coupon->meetsMinimum($subtotal),
                'min_subtotal' => $coupon->min_subtotal,
            ] : null,
        ];
    }

    private function clamp(int $quantity): int
    {
        return max(1, min($quantity, (int) config('shop.max_quantity')));
    }
}
