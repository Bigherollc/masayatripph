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
        Schema::table('transport_vehicle_pricing', function (Blueprint $table) {

            if (!Schema::hasColumn('transport_vehicle_pricing', 'base_fare_points')) {
                $table->decimal('base_fare_points', 10, 2)->default(0)->after('base_fare');
            }

            if (!Schema::hasColumn('transport_vehicle_pricing', 'half_day_rate_points')) {
                $table->decimal('half_day_rate_points', 10, 2)->default(0)->after('half_day_rate');
            }

            if (!Schema::hasColumn('transport_vehicle_pricing', 'full_day_rate_points')) {
                $table->decimal('full_day_rate_points', 10, 2)->default(0)->after('full_day_rate');
            }

            if (Schema::hasColumn('transport_vehicle_pricing', 'hourly_rate')) {
                // We will drop the column as requested by the user ("i dont want hourly rate")
                // but making it nullable is safer to prevent data loss if they change their mind.
                // However, user said "remove hourly rate".
                // Let's drop it to be precise.
                $table->dropColumn('hourly_rate');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transport_vehicle_pricing', function (Blueprint $table) {
            $table->dropColumn(['base_fare_points', 'half_day_rate_points', 'full_day_rate_points']);
            if (!Schema::hasColumn('transport_vehicle_pricing', 'hourly_rate')) {
                $table->decimal('hourly_rate', 10, 2)->default(0);
            }
        });
    }
};
