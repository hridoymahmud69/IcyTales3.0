<?php

namespace App\Policies;

use App\Models\User;

/**
 * Base policy for admin-managed storefront resources: every action is allowed
 * when the admin has the resource's permission on the `admin` guard.
 *
 * Child policies only set $permission (see ShopPermissionSeeder::PERMISSIONS).
 */
abstract class AdminPolicy
{
    protected string $permission;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user): bool
    {
        return $this->allowed($user);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user);
    }

    public function update(User $user): bool
    {
        return $this->allowed($user);
    }

    public function delete(User $user): bool
    {
        return $this->allowed($user);
    }

    protected function allowed(User $user): bool
    {
        // checkPermissionTo() returns false (instead of throwing) when the permission is missing.
        return $user->checkPermissionTo($this->permission, 'admin');
    }
}
