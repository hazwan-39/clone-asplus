<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('order_number')->nullable();
            $table->timestamp('order_date')->nullable();
            $table->timestamp('expected_delivery_date')->nullable();
            $table->decimal('total_amount', 15, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('title')->nullable();
            $table->longText('notes')->nullable();
            $table->longText('terms')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
