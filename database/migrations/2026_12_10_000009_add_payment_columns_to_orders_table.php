<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Online payments (SSLCommerz): whether and when an order was paid, and the gateway's references.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // unpaid (cash on delivery) | pending (awaiting online payment) | paid | failed | cancelled
            $table->string('payment_status', 20)->default('unpaid')->after('payment_method')->index();
            $table->string('transaction_id', 64)->nullable()->unique()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('transaction_id');
            // Gateway references for the admin: val_id, bank_tran_id, card_type, risk_level…
            $table->json('payment_details')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['transaction_id']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn(['payment_status', 'transaction_id', 'paid_at', 'payment_details']);
        });
    }
};
