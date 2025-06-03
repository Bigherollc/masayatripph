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
        Schema::table('diningUsers', function (Blueprint $table) {
            // Drop the existing foreign key
            $table->dropForeign(['restaurantId']);
            // Add the new foreign key with cascade on delete
            $table->foreign('restaurantId')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diningUsers', function (Blueprint $table) {
            $table->dropForeign(['restaurantId']);
            $table->foreign('restaurantId')
                ->references('id')->on('restaurant');
        });
    }
};
