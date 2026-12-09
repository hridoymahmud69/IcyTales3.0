<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Admin permissions for managing the storefront. Idempotent: safe to run on an
 * existing database (`php artisan db:seed --class=ShopPermissionSeeder`).
 */
class ShopPermissionSeeder extends Seeder
{
    public const GUARD = 'admin';

    /**
     * Permission => what it unlocks in the admin panel.
     */
    public const PERMISSIONS = [
        'manage catalogue' => 'Products, categories and coupons',
        'manage orders' => 'Orders',
        'manage customers' => 'Contact messages, newsletter subscribers and product reviews',
        'manage content' => 'Page content, testimonials, team members and FAQs',
        'manage setting' => 'Site settings',
    ];

    public function run(): void
    {
        $permissions = collect(array_keys(self::PERMISSIONS))->map(
            fn (string $name) => Permission::firstOrCreate(['name' => $name, 'guard_name' => self::GUARD]),
        );

        Role::firstOrCreate(['name' => 'super admin', 'guard_name' => self::GUARD])
            ->givePermissionTo($permissions);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
