<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('account_id')->nullable();
            $table->foreign('account_id', 'account_fk_9016359')->references('id')->on('accounts');
            $table->unsignedBigInteger('payment_account_id')->nullable();
            $table->foreign('payment_account_id', 'payment_account_fk_9016362')->references('id')->on('accounts');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016369')->references('id')->on('teams');
        });
    }
}
