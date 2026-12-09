<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Promo codes advertised on the storefront.
     */
    public function run(): void
    {
        // "Get 20% Off All Vegan Ice Creams! Use code: VEGAN20" (FAQ page). Applied to the whole
        // order for now: the catalogue has no vegan flag yet.
        Coupon::updateOrCreate(
            ['code' => 'VEGAN20'],
            ['type' => Coupon::TYPE_PERCENT, 'value' => 20, 'is_active' => true],
        );

        // Summer Special banner (Home + Special Offers): "Get 15% Off Your Whole Summer Order!
        // Use code: SUMMER50". Keep the banner copy in SummerSpecial.vue in step with this.
        Coupon::updateOrCreate(
            ['code' => 'SUMMER50'],
            ['type' => Coupon::TYPE_PERCENT, 'value' => 15, 'is_active' => true],
        );

        // "Get 10% off your first order" (newsletter section), emailed to new subscribers.
        Coupon::updateOrCreate(
            ['code' => config('shop.newsletter_coupon')],
            ['type' => Coupon::TYPE_PERCENT, 'value' => 10, 'is_active' => true],
        );
    }
}
