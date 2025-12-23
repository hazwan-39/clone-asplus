<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToBankTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->foreign('bank_account_id', 'bank_account_fk_9016587')->references('id')->on('bank_accounts');
            $table->unsignedBigInteger('related_journal_entry_id')->nullable();
            $table->foreign('related_journal_entry_id', 'related_journal_entry_fk_9016592')->references('id')->on('journal_entries');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016596')->references('id')->on('teams');
        });
    }
}
