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
        // Add individual and compound indexes to frequently queried columns
        // to improve database search and filtering performance.
        Schema::table('parties', function (Blueprint $table) {
            $table->index('code');
            $table->index('sensitivity');
            $table->index('is_active');
            $table->index('city_id');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            // Compound indexes for common queries filtering by type/party alongside dates
            $table->index('date');
            $table->index(['type', 'date']);
            $table->index(['party_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safely remove all added indexes during rollback
        Schema::table('parties', function (Blueprint $table) {
            $table->dropIndex(['code']);
            $table->dropIndex(['sensitivity']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['city_id']);
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            // MySQL uses the ['party_id', 'date'] index to satisfy the party_id foreign key constraint.
            // Before we can safely drop this index, we must temporarily drop the foreign key constraint
            // and recreate it afterwards so MySQL doesn't block the rollback.
            $table->dropForeign(['party_id']);
            
            $table->dropIndex(['date']);
            $table->dropIndex(['type', 'date']);
            $table->dropIndex(['party_id', 'date']);
            
            // Re-establish the foreign key constraint
            $table->foreign('party_id')->references('id')->on('parties');
        });
    }
};