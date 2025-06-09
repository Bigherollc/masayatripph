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
        Schema::table('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->dropForeign(['transactionDealsId']);
            $table->foreign('transactionDealsId')
                ->references('id')->on('transactionDeals')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->dropForeign(['transactionDealsId']);
            $table->foreign('transactionDealsId')
                ->references('id')->on('transactionDeals');
        });
    }
};
