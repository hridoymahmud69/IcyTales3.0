<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Staff shown on the About carousel and the Our Team page.
 */
class TeamMember extends Model
{
    use HasSortOrder;

    /** Social profiles a member can link, in display order. */
    public const SOCIALS = ['facebook', 'instagram', 'youtube'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'socials' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * What TeamMemberCard needs. Empty social links are left out (hidden on the card).
     *
     * @return array<string, mixed>
     */
    public function toCard(): array
    {
        return [
            ...$this->only(['id', 'name', 'role']),
            'image' => $this->photo,
            'socials' => array_filter($this->socials ?? []),
        ];
    }
}
