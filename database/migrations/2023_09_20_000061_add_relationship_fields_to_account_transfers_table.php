<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToAccountTransfersTable extends Migration
{
    public function up()
    {
        Schema::table('account_transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('from_account_id')->nullable();
            $table->foreign('from_account_id', 'from_account_fk_9016627')->references('id')->on('accounts');
            $table->unsignedBigInteger('to_account_id')->nullable();
            $table->foreign('to_account_id', 'to_account_fk_9016628')->references('id')->on('accounts');
            $table->unsignedBigInteger('related_journal_entry_id')->nullable();
            $table->foreign('related_journal_entry_id', 'related_journal_entry_fk_9016633')->references('id')->on('journal_entries');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016637')->references('id')->on('teams');
        });
    }
}
