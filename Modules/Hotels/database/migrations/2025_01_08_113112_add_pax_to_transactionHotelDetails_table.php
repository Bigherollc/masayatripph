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
        Schema::table('transactionHotelDetails', function (Blueprint $table) {
            $table->integer('adults')->after('roomId')->default(0);
            $table->integer('children')->after('adults')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionHotelDetails', function (Blueprint $table) {
            $table->dropColumn('adults');
            $table->dropColumn('children');
        });
    }
};
