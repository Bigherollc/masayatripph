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
        Schema::table('transactionActionHistories', function (Blueprint $table) {
            // Update transactionId foreign key
            $table->dropForeign(['transactionId']);
            $table->foreign('transactionId')
                ->references('id')->on('transactions')
                ->onDelete('cascade');
            // Update userid foreign key
            $table->dropForeign(['userid']);
            $table->foreign('userid')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionActionHistories', function (Blueprint $table) {
            // Revert transactionId foreign key
            $table->dropForeign(['transactionId']);
            $table->foreign('transactionId')
                ->references('id')->on('transactions');
            // Revert userid foreign key
            $table->dropForeign(['userid']);
            $table->foreign('userid')
                ->references('id')->on('users');
        });
    }
};
