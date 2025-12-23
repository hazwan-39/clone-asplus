<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToAccountTypesTable extends Migration
{
    public function up()
    {
        Schema::table('account_types', function (Blueprint $table) {
            $table->unsignedBigInteger('system_type_id')->nullable();
            $table->foreign('system_type_id', 'system_type_fk_9023305')->references('id')->on('system_types');
        });
    }
}
