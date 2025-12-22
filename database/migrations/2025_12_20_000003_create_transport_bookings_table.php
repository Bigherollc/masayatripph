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
        Schema::create('transport_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique();
            $table->foreignId('vehicle_id')->constrained('transport_vehicles')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Service type: pickup_drop or car_hire
            $table->enum('service_type', ['pickup_drop', 'car_hire']);
            
            // Customer information
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->string('customer_country_code')->nullable();
            
            // Pickup location (used for both services)
            $table->string('pickup_address');
            $table->decimal('pickup_latitude', 10, 8);
            $table->decimal('pickup_longitude', 11, 8);
            
            // Drop location (only for pickup_drop service)
            $table->string('dropoff_address')->nullable();
            $table->decimal('dropoff_latitude', 10, 8)->nullable();
            $table->decimal('dropoff_longitude', 11, 8)->nullable();
            
            // Schedule
            $table->date('pickup_date');
            $table->time('pickup_time');
            $table->boolean('schedule_now')->default(false);
            
            // For car hire: duration type and value
            $table->enum('hire_duration_type', ['hourly', 'half_day', 'daily'])->nullable();
            $table->integer('hire_duration_value')->nullable(); // Number of hours/half-days/days
            $table->timestamp('hire_end_time')->nullable();
            
            // For pickup_drop: distance and estimated time
            $table->decimal('distance_km', 10, 2)->nullable();
            $table->integer('estimated_duration_minutes')->nullable();
            
            // Pricing
            $table->decimal('base_fare', 10, 2)->default(0);
            $table->decimal('distance_fare', 10, 2)->default(0);
            $table->decimal('duration_fare', 10, 2)->default(0);
            $table->decimal('taxes_fees', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency', 10)->default('PHP');
            
            // Payment
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending'); // pending, paid, failed, refunded
            $table->string('payment_reference')->nullable();
            $table->string('payment_intent_id')->nullable(); // For Airwallex/Stripe payment intents
            $table->timestamp('paid_at')->nullable();
            
            // Booking status
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->text('special_request')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transport_bookings');
    }
};
