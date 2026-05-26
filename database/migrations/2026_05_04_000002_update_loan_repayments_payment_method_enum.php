<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE loan_repayments MODIFY COLUMN payment_method ENUM('mobile_money', 'debit_card', 'bank_transfer', 'cash', 'savings_deduction') DEFAULT 'mobile_money'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE loan_repayments MODIFY COLUMN payment_method ENUM('mobile_money', 'debit_card', 'bank_transfer', 'cash') DEFAULT 'mobile_money'");
    }
};