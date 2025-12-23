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
        Schema::table('packages', function (Blueprint $table) {
            $table->decimal('price_discount', 15, 2)->nullable()->after('features')->default(0.00);
            $table->decimal('annual_price', 15, 2)->nullable()->after('price_discount')->default(0.00);
            $table->decimal('annual_price_discount', 15, 2)->nullable()->after('annual_price')->default(0.00);
            $table->integer('max_employee')->after('annual_price_discount')->default(0);
            $table->integer('storage_size')->after('max_employee')->default(0);
            $table->string('storage_unit')->after('storage_size')->default('gb');
            $table->string('sort')->after('storage_unit')->nullable();
            $table->json('modules')->after('sort');
            $table->string('type')->after('modules'); // free | payment
            // $table->json('type')->after('modules');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            //
        });
    }
};
