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
        Schema::create('transport_vehicle_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('transport_vehicles')->onDelete('cascade');
            
            // Pickup & Drop pricing (per km)
            $table->decimal('price_per_km', 10, 2)->default(0);
            $table->decimal('base_fare', 10, 2)->default(0); // Minimum fare
            
            // Car Hire pricing
            $table->decimal('hourly_rate', 10, 2)->default(0);
            $table->decimal('half_day_rate', 10, 2)->default(0); // e.g., 4-5 hours
            $table->decimal('full_day_rate', 10, 2)->default(0); // e.g., 8-12 hours
            $table->integer('half_day_hours')->default(4); // Hours considered as half day
            $table->integer('full_day_hours')->default(8); // Hours considered as full day
            
            $table->string('currency', 10)->default('PHP');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_vehicle_pricing');
    }
};
