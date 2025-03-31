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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('membership_tier_id')->nullable()->constrained('membership_tiers');
            $table->integer('masaya_points')->default(0);
            $table->string('phone')->nullable();
            $table->boolean('is_member')->default(false);
            $table->date('membership_expires_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['membership_tier_id']);
            $table->dropColumn("masaya_points");
            $table->dropColumn("phone");
            $table->dropColumn("is_member");
            $table->dropColumn("membership_expires_at");
        });
    }
};
