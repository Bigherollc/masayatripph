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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Remove orphaned transactionDeals records before adding the constraint
        DB::table('transactionDeals')
            ->whereNotIn('transactionId', function ($query) {
                $query->select('id')->from('transactions');
            })
            ->delete();

        Schema::table('transactionDeals', function (Blueprint $table) {
            // Add the new foreign key with cascade on delete
            $table->dropForeign(['transactionId']);
            $table->foreign('transactionId')
                ->references('id')->on('transactions')
                ->onDelete('cascade');
        });

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionDeals', function (Blueprint $table) {
            $table->dropForeign(['transactionId']);
        });
    }
};
