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
        Schema::table('actionHistories', function (Blueprint $table) {
            // Drop the existing foreign key
            $table->dropForeign(['userId']);
            // Add the new foreign key with cascade on delete
            $table->foreign('userId')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actionHistories', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->foreign('userId')
                ->references('id')->on('users');
        });
    }
};
