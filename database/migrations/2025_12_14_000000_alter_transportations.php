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
        Schema::table('transportations', function (Blueprint $table) {
            if (!Schema::hasColumn('transportations', 'startTime')) {
                $table->time('startTime')->nullable()->after('endPoint');
            }
            if (!Schema::hasColumn('transportations', 'endTime')) {
                $table->time('endTime')->nullable()->after('startTime');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportations', function (Blueprint $table) {
            $table->dropColumn(['startTime', 'endTime']);
        });
    }
};
