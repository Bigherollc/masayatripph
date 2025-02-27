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
        Schema::create('restaurant', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('street_address');
            $table->string('city');
            $table->foreignId('country_id')->constrained('countries');
            $table->text('description')->nullable();
            $table->string('email')->unique();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('longitude', 10, 7);
            $table->decimal('latitude', 10, 7);
            $table->date('contract_expiration')->nullable();
            $table->foreignId('franchise_id')->constrained('franchise');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key constraints in the 'restaurant' table
        Schema::table('restaurant', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant', 'country_id')) {
                $table->dropForeign(['country_id']);
                $table->dropColumn('country_id');
            }
            if (Schema::hasColumn('restaurant', 'franchise_id')) {
                $table->dropForeign(['franchise_id']);
                $table->dropColumn('franchise_id');
            }
        });

        Schema::dropIfExists('restaurant');
    }
};
