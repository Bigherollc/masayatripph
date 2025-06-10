<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_coupons', function (Blueprint $table) {
            // First, drop the existing foreign key
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('user_coupons', function (Blueprint $table) {
            // Then re-add the column and define the new foreign key with cascade
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_coupons', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('user_coupons', function (Blueprint $table) {
            // Re-add the column without cascade (or with previous settings)
            $table->foreignId('user_id')->constrained('users');
        });
    }
};
