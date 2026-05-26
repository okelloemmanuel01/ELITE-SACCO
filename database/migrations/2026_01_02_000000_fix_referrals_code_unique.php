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
        Schema::table('referrals', function (Blueprint $table) {
            // Remove the unique constraint from code column
            // Multiple referrals can use the same referral code
            $table->dropUnique(['code']);
            // Add composite unique index on referrer_id and referee_id instead
            $table->unique(['referrer_id', 'referee_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            // Restore the original unique constraint
            $table->dropUnique(['referrer_id', 'referee_id']);
            $table->unique('code');
        });
    }
};
