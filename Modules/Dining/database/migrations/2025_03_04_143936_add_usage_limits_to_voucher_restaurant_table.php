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
           $table->integer('usage_limit_coupon')->nullable()->after('restaurant_id')->comment('Maximum number of times the coupon can be used by all customers');;
           $table->integer('usage_limit_person')->nullable()->after('restaurant_id')->comment('Maximum number of times a person can use the coupon before it becomes invalid to that specific person');;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->dropColumn('usage_limit_coupon');
            $table->dropColumn('usage_limit_person');
        });
    }
};
