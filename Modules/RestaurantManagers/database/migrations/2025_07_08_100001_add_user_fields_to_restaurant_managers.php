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
        Schema::table('restaurant_managers', function (Blueprint $table) {
            // Add the user fields if they don't exist
            if (!Schema::hasColumn('restaurant_managers', 'firstName')) {
                $table->string('firstName')->after('id');
            }
            if (!Schema::hasColumn('restaurant_managers', 'lastName')) {
                $table->string('lastName')->after('firstName');
            }
            if (!Schema::hasColumn('restaurant_managers', 'email')) {
                $table->string('email')->after('lastName');
            }
            if (!Schema::hasColumn('restaurant_managers', 'password')) {
                $table->string('password')->after('email');
            }
        });
        
        // Add unique constraint on email if it doesn't exist
        try {
            Schema::table('restaurant_managers', function (Blueprint $table) {
                $table->unique('email');
            });
        } catch (\Exception $e) {
            // Unique constraint might already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_managers', function (Blueprint $table) {
            $table->dropColumn(['firstName', 'lastName', 'email', 'password']);
        });
    }
};
