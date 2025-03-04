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
            $table->string('description')->nullable()->after('name');
            $table->string('image_path')->nullable()->after('description');
            $table->string('image_name')->nullable()->after('image_path');
            $table->string('button_label')->nullable()->after('restaurant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->dropColumn('image_path');
            $table->dropColumn('image_name');
        });
    }
};
