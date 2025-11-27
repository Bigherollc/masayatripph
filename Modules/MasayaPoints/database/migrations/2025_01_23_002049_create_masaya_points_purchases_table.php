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
        Schema::create('masaya_points_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('transaction_id');
            $table->string('payment_reference_no');
            $table->float('points')->default(0);
            $table->float('extra_points')->default(0);
            $table->string('currency')->default('PHP');
            $table->float('price')->default(0);
            $table->string('payment_method')->nullable();
            $table->enum('status',['paid','pending','failed','refunded'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masaya_points_orders');
    }
};
