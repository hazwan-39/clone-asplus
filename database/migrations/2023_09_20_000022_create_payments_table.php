<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('payment_date');
            $table->decimal('payment_amount', 15, 2);
            $table->string('payment_method');
            $table->string('payment_reference')->nullable();
            $table->string('status');
            $table->longText('remark')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
