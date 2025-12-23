<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamp('transaction_date');
            $table->longText('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('transaction_type');
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
