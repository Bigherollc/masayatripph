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
        Schema::create('user_voucher', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_restaurant_id')->nullable();
            $table->string('unique_identifier');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->boolean('is_redeem')->default(false);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('voucher_restaurant_id')->references('id')->on('voucher_restaurant')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_voucher');
    }
};
