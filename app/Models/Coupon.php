<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    public const TYPE_PERCENT = 'percent';

    public const TYPE_FIXED = 'fixed';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_subtotal' => 'decimal:2',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Active coupons inside their (optional) date window.
     */
    public function scopeRedeemable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
    }

    public static function findRedeemable(string $code): ?self
    {
        return static::redeemable()->where('code', strtoupper(trim($code)))->first();
    }

    public function meetsMinimum(float $subtotal): bool
    {
        return $this->min_subtotal === null || $subtotal >= (float) $this->min_subtotal;
    }

    /**
     * Discount amount for a subtotal, never more than the subtotal itself.
     */
    public function discountFor(float $subtotal): float
    {
        if (! $this->meetsMinimum($subtotal)) {
            return 0.0;
        }

        $discount = $this->type === self::TYPE_FIXED
            ? (float) $this->value
            : $subtotal * (float) $this->value / 100;

        return round(min($discount, $subtotal), 2);
    }

    /**
     * The coupon promoted on the storefront banner, if it can be redeemed right now.
     */
    public static function promotion(): ?self
    {
        $code = config('shop.promo_coupon');

        return $code ? static::findRedeemable($code) : null;
    }

    /**
     * Short amount for badges and headlines: "15%" or "$5".
     */
    public function badge(): string
    {
        $value = rtrim(rtrim(number_format((float) $this->value, 2), '0'), '.');

        return $this->type === self::TYPE_FIXED ? '$'.$value : $value.'%';
    }

    /**
     * What the promotion banner needs, and nothing else.
     *
     * @return array{code: string, badge: string, min_subtotal: ?string, ends_at: ?string}
     */
    public function toPromo(): array
    {
        return [
            'code' => $this->code,
            'badge' => $this->badge(),
            'min_subtotal' => $this->min_subtotal,
            'ends_at' => $this->expires_at?->format('F j, Y'),
        ];
    }

    public function label(): string
    {
        return $this->badge().' off';
    }
}
