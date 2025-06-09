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
        Schema::table('rooms', function (Blueprint $table) {
            // Update ratePlanId foreign key
            $table->dropForeign(['ratePlanId']);
            $table->foreign('ratePlanId')
                ->references('id')->on('ratePlans')
                ->onDelete('cascade');
            // Update discountRateId foreign key
            $table->dropForeign(['discountRateId']);
            $table->foreign('discountRateId')
                ->references('id')->on('roomDiscountRates')
                ->onDelete('cascade');
            // Update hotelId foreign key
            $table->dropForeign(['hotelId']);
            $table->foreign('hotelId')
                ->references('id')->on('hotels')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Revert ratePlanId foreign key
            $table->dropForeign(['ratePlanId']);
            $table->foreign('ratePlanId')
                ->references('id')->on('ratePlans');
            // Revert discountRateId foreign key
            $table->dropForeign(['discountRateId']);
            $table->foreign('discountRateId')
                ->references('id')->on('roomDiscountRates');
            // Revert hotelId foreign key
            $table->dropForeign(['hotelId']);
            $table->foreign('hotelId')
                ->references('id')->on('hotels');
        });
    }
};
