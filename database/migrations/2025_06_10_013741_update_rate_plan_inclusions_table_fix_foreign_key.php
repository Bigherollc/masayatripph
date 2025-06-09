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
        Schema::table('ratePlanInclusions', function (Blueprint $table) {
            $table->dropForeign(['ratePlanId']);
            $table->foreign('ratePlanId')
                ->references('id')->on('ratePlans')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ratePlanInclusions', function (Blueprint $table) {
            $table->dropForeign(['ratePlanId']);
            $table->foreign('ratePlanId')
                ->references('id')->on('ratePlans');
        });
    }
};
