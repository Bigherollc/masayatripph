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
        // Check if the 'unique' column is already unique
        $hasUniqueConstraint = Schema::hasIndex('voucher_restaurant', 'voucher_restaurant_unique_unique');

        if (!$hasUniqueConstraint) {
            Schema::table('voucher_restaurant', function (Blueprint $table) {
                $table->unique('unique')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasUniqueConstraint = Schema::hasIndex('voucher_restaurant', 'voucher_restaurant_unique_unique');

        if ($hasUniqueConstraint) {
            Schema::table('voucher_restaurant', function (Blueprint $table) {
                $table->dropUnique(['unique']);
            });
            Schema::table('voucher_restaurant', function (Blueprint $table) {
                $table->string('unique')->change();
            });
        }
    }
};
