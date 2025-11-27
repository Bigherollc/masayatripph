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
        Schema::create('restaurant_manager_restaurant', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_manager_id')->constrained('restaurant_managers')->onDelete('cascade');
            $table->foreignId('restaurant_id')->constrained('restaurant')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['restaurant_manager_id', 'restaurant_id'], 'mgr_restaurant_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_manager_restaurant');
    }
};
