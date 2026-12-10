<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Status => label, in the order an order moves through them.
     */
    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_PROCESSING => 'Processing',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    public const PAYMENT_COD = 'cod';

    public const PAYMENT_ONLINE = 'sslcommerz';

    /** Payment method => label shown to customers and admins. */
    public const PAYMENT_METHODS = [
        self::PAYMENT_COD => 'Cash on delivery',
        self::PAYMENT_ONLINE => 'Online payment (SSLCommerz)',
    ];

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PENDING = 'pending';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    public const PAYMENT_CANCELLED = 'cancelled';

    /** Payment status => label. */
    public const PAYMENT_STATUSES = [
        self::PAYMENT_UNPAID => 'Pay on delivery',
        self::PAYMENT_PENDING => 'Awaiting payment',
        self::PAYMENT_PAID => 'Paid',
        self::PAYMENT_FAILED => 'Payment failed',
        self::PAYMENT_CANCELLED => 'Payment cancelled',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'payment_details' => 'array',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Orders that count towards revenue: not cancelled, and not still waiting for an online payment.
     */
    public function scopeCountsTowardsRevenue(Builder $query): Builder
    {
        return $query->notCancelled()->where('payment_status', '!=', self::PAYMENT_PENDING);
    }

    /**
     * Orders that hold their coupon (an order awaiting payment keeps it until it expires or fails).
     */
    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    public function scopeAwaitingPayment(Builder $query): Builder
    {
        return $query->where('payment_method', self::PAYMENT_ONLINE)->where('payment_status', self::PAYMENT_PENDING);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    /**
     * Record a confirmed online payment. Returns false when it was already recorded (the
     * browser callback and the IPN can both arrive), so emails go out only once.
     *
     * @param  array<string, mixed>  $payment  the gateway's validation response
     */
    public function markPaid(array $payment): bool
    {
        return DB::transaction(function () use ($payment) {
            $order = static::whereKey($this->getKey())->lockForUpdate()->first();

            if ($order->isPaid()) {
                return false;
            }

            $order->update([
                'payment_status' => self::PAYMENT_PAID,
                'paid_at' => now(),
                // A late payment for an order that had been given up on brings it back.
                'status' => $order->status === self::STATUS_CANCELLED ? self::STATUS_PENDING : $order->status,
                'payment_details' => collect($payment)->only([
                    'val_id', 'bank_tran_id', 'card_type', 'card_brand', 'card_issuer', 'card_no',
                    'amount', 'currency_amount', 'currency_type', 'store_amount', 'risk_level', 'risk_title', 'tran_date',
                ])->all(),
            ]);

            $this->setRawAttributes($order->getAttributes(), true);

            return true;
        });
    }

    /**
     * An online payment did not go through (failed, cancelled or abandoned): the order is
     * cancelled, which also gives any coupon use back.
     */
    public function abandonPayment(string $paymentStatus = self::PAYMENT_FAILED): void
    {
        if ($this->payment_status !== self::PAYMENT_PENDING) {
            return;
        }

        $this->update(['payment_status' => $paymentStatus, 'status' => self::STATUS_CANCELLED]);
    }

    public function customerName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /**
     * Human-friendly, non-sequential order reference, e.g. IT-20261207-K3F9QX.
     */
    public static function generateNumber(): string
    {
        do {
            $number = 'IT-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::where('number', $number)->exists());

        return $number;
    }
}
