<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Parties without a branch go to the first branch.
     * Journal entries always follow their party's branch.
     */
    public function up(): void
    {
        $defaultBranchId = DB::table('branches')->orderBy('id')->value('id');

        // Fresh install: no branches yet, nothing to backfill
        if (! $defaultBranchId) {
            return;
        }

        DB::table('parties')
            ->whereNull('branch_id')
            ->update(['branch_id' => $defaultBranchId]);

        DB::table('journal_entries')->update([
            'branch_id' => DB::raw('(select branch_id from parties where parties.id = journal_entries.party_id)'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * Data-only migration: the previous NULL values are not restored.
     */
    public function down(): void
    {
        //
    }
};
