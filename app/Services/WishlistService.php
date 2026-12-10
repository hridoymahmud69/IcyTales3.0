<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed wishlist (mirrors CartService).
 *
 * Session shape: wishlist => [product_id, …] in the order they were added.
 */
class WishlistService
{
    private const KEY = 'wishlist';

    /** Most products kept, so the session never grows without bound. */
    private const MAX = 100;

    /**
     * @return list<int>
     */
    public function ids(): array
    {
        $ids = session(self::KEY, []);

        return is_array($ids) ? array_values(array_map('intval', $ids)) : [];
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function has(Product $product): bool
    {
        return in_array($product->id, $this->ids(), true);
    }

    /**
     * Add the product, or remove it when it is already there. Returns true when added.
     */
    public function toggle(Product $product): bool
    {
        if ($this->has($product)) {
            $this->remove($product);

            return false;
        }

        $ids = [...$this->ids(), $product->id];
        session()->put(self::KEY, array_slice($ids, -self::MAX));

        return true;
    }

    public function remove(Product $product): void
    {
        session()->put(self::KEY, array_values(array_diff($this->ids(), [$product->id])));
    }

    /**
     * Products still on sale, newest addition first. Products the admin has switched
     * off or deleted are skipped (and dropped from the session).
     *
     * @param  list<string>  $columns
     * @return Collection<int, Product>
     */
    public function items(array $columns = ['*']): Collection
    {
        $ids = $this->ids();
        if ($ids === []) {
            return collect();
        }

        $products = Product::active()->whereKey($ids)->get($columns)->keyBy('id');

        $kept = array_values(array_filter($ids, fn (int $id) => $products->has($id)));
        if ($kept !== $ids) {
            session()->put(self::KEY, $kept);
        }

        return collect(array_reverse($kept))->map(fn (int $id) => $products[$id])->values();
    }
}
