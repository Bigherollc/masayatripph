<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiningUsersTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('diningUsers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurantId')->references('id')->on('restaurant');
            $table->foreignId('userId')->references('id')->on('users');
            $table->string('designation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diningUsers');
    }
};
