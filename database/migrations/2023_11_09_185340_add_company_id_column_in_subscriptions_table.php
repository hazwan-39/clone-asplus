<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->after('package_id');
            $table->string('package_type')->after('status');
            $table->string('order_ref')->after('package_type')->nullable();
            $table->string('billing_id')->after('order_ref')->nullable();
            $table->string('status_payment')->after('billing_id')->nullable()->default('pending'); // pending|paid|failed
            $table->decimal('price', 15, 2)->default(0.00)->nullable()->after('status_payment');
            $table->decimal('gateway_charge', 15, 2)->default(0.00)->nullable()->after('price');
            $table->timestampTz('payment_paid_at')->useCurrent()->after('gateway_charge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            //
        });
    }
};
