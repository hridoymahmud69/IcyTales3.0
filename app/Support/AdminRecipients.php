<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

/**
 * Admin accounts that should hear about storefront activity: everyone holding an
 * admin-guard permission, directly or through a role.
 */
class AdminRecipients
{
    /**
     * @return Collection<int, User>
     */
    public static function withPermission(string $name): Collection
    {
        $permission = Permission::query()->where(['name' => $name, 'guard_name' => 'admin'])->first();

        if (! $permission) {
            return new Collection;
        }

        $grants = fn (Builder $query) => $query->whereKey($permission->getKey());

        return User::query()
            ->where(fn (Builder $query) => $query
                ->whereHas('permissions', $grants)
                ->orWhereHas('roles', fn (Builder $roles) => $roles->whereHas('permissions', $grants)))
            ->get();
    }
}
