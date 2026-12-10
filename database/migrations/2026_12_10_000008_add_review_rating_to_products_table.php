<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * products.rating becomes the average of approved reviews (cached); initial_rating is
     * the admin's starting figure, shown while a product has no approved reviews.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('initial_rating', 2, 1)->default(0)->after('rating');
            $table->unsignedInteger('reviews_count')->default(0)->after('initial_rating');
        });

        DB::table('products')->update(['initial_rating' => DB::raw('rating')]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['initial_rating', 'reviews_count']);
        });
    }
};
