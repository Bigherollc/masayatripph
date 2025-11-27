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
        // Schema::table('transactionDiningDetails', function (Blueprint $table) {
        //     // First drop the old foreign key
        //     $table->dropForeign(['voucher_id']);

        //     // Then add the new foreign key pointing to voucher_restaurent
        //     $table->foreign('voucher_id')
        //           ->references('id')
        //           ->on('voucher_restaurant')
        //           ->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionDiningDetails', function (Blueprint $table) {
            // First drop the new foreign key
            $table->dropForeign(['voucher_id']);

            // Then add the old foreign key pointing to vouchers
            $table->foreign('voucher_id')
                  ->references('id')
                  ->on('vouchers')
                  ->onDelete('cascade');
        });
    }
};
