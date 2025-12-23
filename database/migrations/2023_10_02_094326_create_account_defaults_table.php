<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_defaults', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->decimal('balance', 15, 2)->nullable();
            $table->boolean('is_default')->default(0)->nullable();
            $table->string('is_active')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unsignedBigInteger('account_type_id')->nullable();
            // $table->foreign('account_type_id', 'account_type_fk')->references('id')->on('account_types');
            $table->unsignedBigInteger('type_id')->nullable();
            // $table->foreign('type_id', 'type_fk')->references('id')->on('account_categories');
            $table->unsignedBigInteger('parent_account_id')->nullable();
            // $table->foreign('parent_account_id', 'parent_account_fk')->references('id')->on('accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_defaults');
    }
};
