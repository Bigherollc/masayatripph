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
        Schema::table('transactionDiningDetails', function (Blueprint $table) {
            // Remove dining_id column and its foreign key constraint
            $table->dropForeign(['diningId']);  // Dropping the foreign key constraint
            $table->dropColumn('diningId');     // Dropping the dining_id column

            // Add the new voucher_id column
            $table->unsignedBigInteger('voucher_id');  // Add voucher_id as an unsigned integer

            // Optionally, if you want to add a foreign key for voucher_id:
            $table->foreign('voucher_id')->references('id')->on('vouchers')->onDelete('cascade');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionDiningDetails', function (Blueprint $table) {
            // Add dining_id column and its foreign key constraint
            $table->unsignedBigInteger('diningId');  // Add dining_id as an unsigned integer
            $table->foreign('diningId')->references('id')->on('dinings')->onDelete('cascade');

            // Remove the voucher_id column and its foreign key constraint
            $table->dropForeign(['voucher_id']);  // Dropping the foreign key constraint
            $table->dropColumn('voucher_id');     // Dropping the voucher_id column
        });
    }
};
