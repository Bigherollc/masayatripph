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
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->decimal('discount_rate', 5, 2)->default(0)->after('description'); // Discount percentage
            $table->integer('points_multiplier')->default(0)->after('discount_rate');; // Multiplier for earning Masaya Points
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->dropColumn('discount_rate');
            $table->dropColumn('points_multiplier');
        });
    }
};
