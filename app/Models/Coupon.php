<?php

namespace App\Models;

use App\Support\Money;
use App\Support\Site;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
            'max_uses' => 'integer',
            'once_per_customer' => 'boolean',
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

    /**
     * A coupon that can be used right now: active, in its date window, uses left.
     */
    public static function findRedeemable(string $code): ?self
    {
        $coupon = static::redeemable()->where('code', strtoupper(trim($code)))->first();

        return $coupon && ! $coupon->isUsedUp() ? $coupon : null;
    }

    /**
     * Orders that used this code. Orders keep the code as a snapshot.
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'coupon_code', 'code');
    }

    /**
     * Uses that count towards the limits: cancelled orders give their use back.
     */
    public function usesCount(): int
    {
        return $this->orders()->notCancelled()->count();
    }

    public function isUsedUp(?int $uses = null): bool
    {
        return $this->max_uses !== null && ($uses ?? $this->usesCount()) >= $this->max_uses;
    }

    /**
     * Whether this email may not use the coupon again (one use per customer).
     */
    public function alreadyUsedBy(string $email): bool
    {
        return $this->once_per_customer
            && $this->orders()->notCancelled()->where('email', $email)->exists();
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
        return static::fromSetting('promo_coupon');
    }

    /**
     * A coupon picked in Site settings > Store (promo_coupon, offer_coupon,
     * newsletter_coupon), if it can be redeemed right now.
     */
    public static function fromSetting(string $key): ?self
    {
        $code = Site::get('store.'.$key);

        return $code ? static::findRedeemable($code) : null;
    }

    /**
     * Short amount for badges and headlines: "15%" or "৳50".
     */
    public function badge(): string
    {
        $value = rtrim(rtrim(number_format((float) $this->value, 2), '0'), '.');

        return $this->type === self::TYPE_FIXED ? Money::symbol().$value : $value.'%';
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
