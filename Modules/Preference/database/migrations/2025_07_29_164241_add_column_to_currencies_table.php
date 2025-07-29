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
        Schema::table('currencies', function (Blueprint $table) {
            $table->decimal('points_value', 10, 2)->default(0)->after('convert_rate')->comment('Value of 1 point in currency');
            $table->decimal('currency_value', 10, 2)->default(0)->after('points_value')->comment('Value of currency in points');
            $table->decimal('currency_ratio', 10, 2)->default(0)->after('currency_value')->comment('Ratio of currency to points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('currencies', function (Blueprint $table) {
            $table->dropColumn(['points_value', 'currency_value', 'currency_ratio']);           
        });
    }
};
