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
        Schema::table('franchise', function (Blueprint $table) {
            $table->string('alias')->nullable()->after('name');
            $table->dateTime('validity_from')->nullable()->after('is_active');
            $table->dateTime('validity_to')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('franchise', function (Blueprint $table) {
            $table->dropColumn('alias');
            $table->dropColumn('validity_from');
            $table->dropColumn('validity_to');
        });
    }
};
