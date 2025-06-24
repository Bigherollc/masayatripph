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
        Schema::create('restaurant_category_food', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('restaurant_menu', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('restaurant_id');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('menu_category_food_id');
            $table->string('name');
            $table->string('image')->nullable();
            $table->decimal('price', 8, 2);
            $table->integer('capacity');
            $table->text('description')->nullable();
            $table->timestamps();
        });
        
        Schema::create('restaurant_menu_category_food', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('menu_id');
            $table->unsignedBigInteger('category_food_id');
            $table->timestamps();
        });

        Schema::table('restaurant_menu_category_food', function (Blueprint $table) {
            $table->foreign('menu_id')->references('id')->on('menu')->onDelete('cascade');
            $table->foreign('category_food_id')->references('id')->on('category_food')->onDelete('cascade');
        });

        Schema::table('restaurant_menu', function (Blueprint $table) {
            $table->foreign('restaurant_id')->references('id')->on('restaurant')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('currency_id')->references('id')->on('currencies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('restaurant_menu_category_food', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropForeign(['category_food_id']);
        });

        Schema::table('restaurant_menu', function (Blueprint $table) {
            $table->dropForeign(['restaurant_id']);
            $table->dropForeign(['currency_id']);
            $table->dropForeign(['created_by']);
        });

        Schema::dropIfExists('restaurant_menu_category_food');
        Schema::dropIfExists('restaurant_category_food');
        Schema::dropIfExists('restaurant_menu');
    }
};
