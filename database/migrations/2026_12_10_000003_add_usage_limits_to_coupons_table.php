<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // Null = unlimited. Uses are counted from orders that were not cancelled.
            $table->unsignedInteger('max_uses')->nullable()->after('min_subtotal');
            $table->boolean('once_per_customer')->default(false)->after('max_uses');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['max_uses', 'once_per_customer']);
        });
    }
};
