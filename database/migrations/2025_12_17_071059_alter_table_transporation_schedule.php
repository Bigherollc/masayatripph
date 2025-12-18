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
        Schema::table('transportation_schedules', function (Blueprint $table) {
            $table->string('starting_point')->after('transportation_id');
            $table->string('end_point')->after('start_time');
            $table->time('end_time')->after('end_point');
            $table->string('city')->after('end_time');
            $table->string('country')->after('city');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transportation_schedules', function (Blueprint $table) {
            $table->dropColumn('starting_point');
            $table->dropColumn('end_point');
            $table->dropColumn('end_time');
            $table->dropColumn('city');
            $table->dropColumn('country');
        });
    }
};
