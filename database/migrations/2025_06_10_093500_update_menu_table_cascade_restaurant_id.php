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
        // menu.restaurant_id
        Schema::table('menu', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });

        // restaurant_images.restaurant_id
        Schema::table('restaurant_images', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });

        // restaurant_schedule.restaurant_id
        Schema::table('restaurant_schedule', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });

        // diningUsers.restaurantId
        Schema::table('diningUsers', function (Blueprint $table) {
            $table->dropForeign(['restaurantId']);
            $table->foreign('restaurantId')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });

        // voucher_restaurant.restaurant_id
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });

        // employees.restaurant_id
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // menu.restaurant_id
        Schema::table('menu', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant');
        });

        // restaurant_images.restaurant_id
        Schema::table('restaurant_images', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant');
        });

        // restaurant_schedule.restaurant_id
        Schema::table('restaurant_schedule', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant');
        });

        // diningUsers.restaurantId
        Schema::table('diningUsers', function (Blueprint $table) {
            $table->dropForeign(['restaurantId']);
            $table->foreign('restaurantId')
                ->references('id')->on('restaurant');
        });

        // voucher_restaurant.restaurant_id
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant');
        });

        // employees.restaurant_id
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->foreign('restaurant_id')
                ->references('id')->on('restaurant');
        });
    }
};