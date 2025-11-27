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
        Schema::table('roomImages', function (Blueprint $table) {
            $table->dropForeign(['roomTypeId']);
            $table->foreign('roomTypeId')
                ->references('id')->on('roomTypes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roomImages', function (Blueprint $table) {
            $table->dropForeign(['roomTypeId']);
            $table->foreign('roomTypeId')
                ->references('id')->on('roomTypes');
        });
    }
};
