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
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('hotelName');
        });

        Schema::table('travelPackages', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('voucherId');
        });

        Schema::table('restaurant', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('travelPackages', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('restaurant', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
