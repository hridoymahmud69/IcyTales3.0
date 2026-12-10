<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A customer's review of a product. Reviews start pending and only approved
 * ones are shown on the storefront or counted in the product's rating.
 */
class ProductReview extends Model
{
    public const STATUSES = ['pending', 'approved', 'rejected'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Keep the product's cached rating in step with its approved reviews.
        // (A new pending review changes nothing: no status change and not approved.)
        static::saved(function (ProductReview $review) {
            if ($review->status === 'approved' || $review->wasChanged(['status', 'rating'])) {
                $review->product?->refreshRating();
            }
        });
        static::deleted(fn (ProductReview $review) => $review->product?->refreshRating());
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Set the moderation status; approved_at records when it was first approved.
     */
    public function moderate(string $status): void
    {
        $this->status = $status;
        if ($status === 'approved') {
            $this->approved_at ??= now();
        }
        $this->save();
    }

    /**
     * What the storefront shows (no email address).
     *
     * @return array<string, mixed>
     */
    public function toPublic(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'rating' => $this->rating,
            'body' => $this->body,
            'date' => ($this->approved_at ?? $this->created_at)?->format('F j, Y'),
        ];
    }
}
