<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToQuotationItemsTable extends Migration
{
    public function up()
    {
        Schema::table('quotation_items', function (Blueprint $table) {
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->foreign('quotation_id', 'quotation_fk_9016534')->references('id')->on('quotations');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id', 'product_fk_9016535')->references('id')->on('items');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->foreign('account_id', 'account_fk_9016536')->references('id')->on('accounts');
            $table->unsignedBigInteger('tax_id')->nullable();
            $table->foreign('tax_id', 'tax_fk_9016541')->references('id')->on('taxes');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016545')->references('id')->on('teams');
        });
    }
}
