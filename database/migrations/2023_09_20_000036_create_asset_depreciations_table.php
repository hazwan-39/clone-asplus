<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetDepreciationsTable extends Migration
{
    public function up()
    {
        Schema::create('asset_depreciations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->timestamp('date')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->decimal('cumulative_depreciation', 15, 2)->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
