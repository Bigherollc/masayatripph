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
        Schema::table('hotelUsers', function (Blueprint $table) {
            // Update userId foreign key
            $table->dropForeign(['userId']);
            $table->foreign('userId')
                ->references('id')->on('users')
                ->onDelete('cascade');
            // Update hotelId foreign key
            $table->dropForeign(['hotelId']);
            $table->foreign('hotelId')
                ->references('id')->on('hotels')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotelUsers', function (Blueprint $table) {
            // Revert userId foreign key
            $table->dropForeign(['userId']);
            $table->foreign('userId')
                ->references('id')->on('users');
            // Revert hotelId foreign key
            $table->dropForeign(['hotelId']);
            $table->foreign('hotelId')
                ->references('id')->on('hotels');
        });
    }
};
