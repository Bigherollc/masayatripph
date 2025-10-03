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
        // Schema::table('user_voucher', function (Blueprint $table) {
        //     // Drop the old foreign key constraint
        //     $table->dropForeign(['processed_by']);
        //     // Add new foreign key constraint to restaurant_managers table
        //     $table->foreign('processed_by')
        //         ->references('id')
        //         ->on('restaurant_managers')
        //         ->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_voucher', function (Blueprint $table) {
            // Drop the foreign key to restaurant_managers
            $table->dropForeign(['processed_by']);
            // Restore the foreign key to users table
            $table->foreign('processed_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
