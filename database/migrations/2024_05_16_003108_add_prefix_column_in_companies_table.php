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
        Schema::table('companies', function (Blueprint $table) {
            $table->string('prefix_invoice')->after('industry_name')->default('INV')->nullable();
            $table->string('prefix_quotation')->after('prefix_invoice')->default('Q')->nullable();
            $table->string('prefix_receipt')->after('prefix_quotation')->default('R')->nullable();
            $table->string('prefix_purchase_order')->after('prefix_receipt')->default('PO')->nullable();
            $table->string('prefix_purchase_bill')->after('prefix_purchase_order')->default('B')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['prefix_invoice','prefix_quotation','prefix_receipt','prefix_purchase_order','prefix_purchase_bill']);
        });
    }
};
