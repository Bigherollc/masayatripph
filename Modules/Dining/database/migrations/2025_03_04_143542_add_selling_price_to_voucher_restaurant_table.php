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
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->integer('selling_price')->nullable()->after('masaya_points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->dropColumn('selling_price');
        });
    }
};
