<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('registration_no')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('website')->nullable();
            $table->longText('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->integer('poscode')->nullable();
            $table->string('country')->nullable();
            $table->boolean('is_billing')->default(0)->nullable();
            $table->boolean('is_shipping')->default(0)->nullable();
            $table->date('financial_year_end')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
