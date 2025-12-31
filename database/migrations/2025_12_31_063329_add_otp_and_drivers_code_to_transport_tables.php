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
        Schema::table('transport_bookings', function (Blueprint $table) {
            $table->string('otp')->nullable()->after('status');
        });

        Schema::table('transport_vehicles', function (Blueprint $table) {
            $table->string('drivers_code')->nullable()->after('plate_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transport_bookings', function (Blueprint $table) {
            $table->dropColumn('otp');
        });

        Schema::table('transport_vehicles', function (Blueprint $table) {
            $table->dropColumn('drivers_code');
        });
    }
};
