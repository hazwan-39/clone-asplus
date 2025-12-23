<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->timestamp('date');
            $table->longText('description');
            $table->decimal('amount', 15, 2);
            $table->decimal('total_amount', 15, 2)->nullable();
            $table->string('transaction_type')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
