<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasSortOrder;

    protected $guarded = ['id'];

    /**
     * Sort options offered on the shop page (query value => label).
     */
    public const SORTS = [
        'default' => 'Default Sorting',
        'price_asc' => 'Price: Low to High',
        'price_desc' => 'Price: High to Low',
        'rating' => 'Top Rated',
        'newest' => 'Newest',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'discount_percent' => 'integer',
            'rating' => 'decimal:1',
            'initial_rating' => 'decimal:1',
            'reviews_count' => 'integer',
            'is_featured' => 'boolean',
            'is_best_seller' => 'boolean',
            'is_active' => 'boolean',
            'colors' => 'array',
            'sizes' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Cache the average of approved reviews in `rating` (cards and "Top Rated" sorting
     * read it); without approved reviews the admin's starting rating is shown.
     */
    public function refreshRating(): void
    {
        $approved = $this->reviews()->approved();
        $count = $approved->count();

        $this->forceFill([
            'reviews_count' => $count,
            // A just-created model has no initial_rating attribute until reloaded: the column defaults to 0.
            'rating' => $count > 0 ? round((float) $approved->avg('rating'), 1) : ($this->initial_rating ?? 0),
        ])->saveQuietly();
    }

    /**
     * Products shoppers may see and buy (the admin can switch a product off).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Whole-number saving of a compare-at price over the price, e.g. 20 for $8 vs $10.
     */
    public static function discountFor(float $price, ?float $compareAt): ?int
    {
        if ($compareAt === null || $compareAt <= $price || $compareAt <= 0) {
            return null;
        }

        return (int) round((1 - $price / $compareAt) * 100);
    }

    /**
     * Products with a struck-through "was" price (Special Offers page).
     */
    public function scopeOnOffer(Builder $query): Builder
    {
        return $query->whereNotNull('compare_at_price');
    }

    /**
     * Shop listing filters: search, categories (slugs), price range and sort.
     *
     * @param  array{q?: ?string, categories?: ?array, min_price?: mixed, max_price?: mixed, sort?: ?string}  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query
            ->when($filters['q'] ?? null, function (Builder $q, string $term) {
                $q->where(fn (Builder $inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%"));
            })
            ->when($filters['categories'] ?? null, fn (Builder $q, array $slugs) => $q
                ->whereHas('category', fn (Builder $c) => $c->whereIn('slug', $slugs)))
            ->when(is_numeric($filters['min_price'] ?? null), fn (Builder $q) => $q
                ->where('price', '>=', (float) $filters['min_price']))
            ->when(is_numeric($filters['max_price'] ?? null), fn (Builder $q) => $q
                ->where('price', '<=', (float) $filters['max_price']));

        return match ($filters['sort'] ?? 'default') {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderBy('id'),
            'rating' => $query->orderByDesc('rating')->orderBy('sort_order'),
            'newest' => $query->latest('id'),
            default => $query->ordered(),
        };
    }

    /**
     * Colour names a shopper can pick for this product.
     *
     * @return list<string>
     */
    public function colorNames(): array
    {
        return array_values(array_column($this->colors ?? [], 'name'));
    }
}
