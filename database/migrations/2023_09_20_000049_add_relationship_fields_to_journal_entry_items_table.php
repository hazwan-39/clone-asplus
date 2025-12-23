<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToJournalEntryItemsTable extends Migration
{
    public function up()
    {
        Schema::table('journal_entry_items', function (Blueprint $table) {
            $table->unsignedBigInteger('journal_entry_id')->nullable();
            $table->foreign('journal_entry_id', 'journal_entry_fk_9016346')->references('id')->on('journal_entries');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->foreign('account_id', 'account_fk_9016347')->references('id')->on('accounts');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->foreign('team_id', 'team_fk_9016354')->references('id')->on('teams');
        });
    }
}
