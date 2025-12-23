<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToPurchasePaymentsTable extends Migration
{
    public function up()
    {
        Schema::table('purchase_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_id')->nullable();
            // $table->foreign('purchase_order_id', 'purchase_order_fk_9017389')->references('id')->on('purchase_orders');
            $table->unsignedBigInteger('payment_account_id')->nullable();
            $table->foreign('payment_account_id', 'payment_account_fk_9017394')->references('id')->on('accounts');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9017400')->references('id')->on('teams');
        });
    }
}
