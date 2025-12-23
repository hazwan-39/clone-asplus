<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToItemsTable extends Migration
{
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('income_account_id')->nullable();
            $table->foreign('income_account_id', 'income_account_fk_9016409')->references('id')->on('accounts');
            $table->unsignedBigInteger('expense_account_id')->nullable();
            $table->foreign('expense_account_id', 'expense_account_fk_9016411')->references('id')->on('accounts');
            $table->unsignedBigInteger('sales_tax_id')->nullable();
            $table->foreign('sales_tax_id', 'sales_tax_fk_9016412')->references('id')->on('taxes');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016417')->references('id')->on('teams');
        });
    }
}
