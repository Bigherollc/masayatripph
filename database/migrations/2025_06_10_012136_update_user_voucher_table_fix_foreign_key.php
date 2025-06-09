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
        Schema::table('user_voucher', function (Blueprint $table) {
            // Update processed_by foreign key
            $table->dropForeign(['processed_by']);
            $table->foreign('processed_by')
                ->references('id')->on('users')
                ->onDelete('cascade');
            // Update transaction_id foreign key
            $table->dropForeign(['transaction_id']);
            $table->foreign('transaction_id')
                ->references('id')->on('transactions')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_voucher', function (Blueprint $table) {
            // Revert processed_by foreign key
            $table->dropForeign(['processed_by']);
            $table->foreign('processed_by')
                ->references('id')->on('users');
            // Revert transaction_id foreign key
            $table->dropForeign(['transaction_id']);
            $table->foreign('transaction_id')
                ->references('id')->on('transactions');
        });
    }
};
