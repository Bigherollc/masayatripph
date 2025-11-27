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
        Schema::table('travelPackages', function (Blueprint $table) {
            $table->string('tour_type')->nullable()->after('tourSubCategory');
            $table->string('tour_category')->nullable()->after('tour_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travelPackages', function (Blueprint $table) {
            //
        });
    }
};
