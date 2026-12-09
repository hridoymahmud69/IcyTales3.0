<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->beforeEach(function () {

        // Setup Roles and Permissions
        $superAdmin = Role::create([
            'name' => 'super admin',
        ]);
        $admin = Role::create([
            'name' => 'admin',
        ]);

        $adminPermissions[] = Permission::create([
            'name' => 'manage admin',
        ]);

        $adminPermissions[] = Permission::create([
            'name' => 'manage role',
        ]);

        $adminPermissions[] = Permission::create([
            'name' => 'manage setting',
        ]);

        $superAdmin->syncPermissions($adminPermissions);

    })
    ->use(RefreshDatabase::class)
    ->in('Feature', 'Unit/Database');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function loginAsUser(?User $user = null): User
{
    $user = $user ?? User::factory()->create();
    test()->actingAs($user);

    return $user;
}

/**
 * Log in through the admin guard as a "super admin" holding only $permissions
 * (created on the `admin` guard, like ShopPermissionSeeder does).
 *
 * @param  list<string>  $permissions
 */
function actingAsAdmin(array $permissions = [], ?User $user = null): User
{
    $user = $user ?? User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'super admin', 'guard_name' => 'admin']);
    $role->syncPermissions(collect($permissions)->map(
        fn (string $name) => Permission::firstOrCreate(['name' => $name, 'guard_name' => 'admin']),
    ));
    $user->assignRole($role);

    test()->actingAs($user, 'admin');

    return $user;
}

/**
 * A storefront order (as checkout would store it) with optional line items.
 *
 * @param  array<string, mixed>  $attributes
 * @param  list<array<string, mixed>>  $items
 */
function makeOrder(array $attributes = [], array $items = []): Order
{
    static $n = 0;
    $n++;

    $order = Order::create([
        'number' => 'IT-TEST-'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
        'status' => 'pending',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.test',
        'phone' => '0400 000 000',
        'address' => '1 Cone St',
        'city' => 'Melbourne',
        'postcode' => '3000',
        'country' => 'Australia',
        'subtotal' => 20,
        'discount' => 0,
        'shipping' => 0,
        'total' => 20,
        ...$attributes,
    ]);

    foreach ($items as $item) {
        $order->items()->create([
            'product_name' => 'Vanilla Cone',
            'unit_price' => 5,
            'quantity' => 1,
            'line_total' => 5,
            ...$item,
        ]);
    }

    return $order;
}
