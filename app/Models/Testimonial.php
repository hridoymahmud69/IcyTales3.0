<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Customer quote for the Home testimonials slider and/or the Reviews page.
 */
class Testimonial extends Model
{
    use HasSortOrder;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'show_on_home' => 'boolean',
            'show_on_reviews' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * What the storefront cards need.
     *
     * @return array<string, mixed>
     */
    public function toCard(): array
    {
        return $this->only(['id', 'name', 'role', 'quote', 'avatar', 'rating']);
    }
}
