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
        Schema::create('transport_vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('vehicle_type'); // sedan, suv, van, luxury
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('plate_number')->nullable();
            $table->integer('passenger_capacity')->default(4);
            $table->integer('luggage_capacity')->default(2);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            
            // Vehicle parked location (headquarters for this vehicle)
            $table->string('parked_address');
            $table->decimal('parked_latitude', 10, 8);
            $table->decimal('parked_longitude', 11, 8);
            $table->integer('service_radius_km')->default(30);
            
            // Service availability
            $table->boolean('available_for_pickup_drop')->default(true);
            $table->boolean('available_for_car_hire')->default(true);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_vehicles');
    }
};
