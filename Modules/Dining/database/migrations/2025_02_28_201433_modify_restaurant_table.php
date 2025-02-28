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
        Schema::table('restaurant', function (Blueprint $table) {
            $table->string('contract_file')->nullable()->change();
            $table->string('contract_file_path')->nullable()->change();
            $table->string('contract_expiration')->nullable()->change();
            $table->unsignedBigInteger('franchise_id')->nullable()->change();
            $table->string('image')->nullable()->change();
            $table->string('image_path')->nullable()->change();
            $table->string('longitude')->nullable()->change();
            $table->string('latitude')->nullable()->change();
            $table->string('contact_person')->nullable()->change();
            $table->string('contact_number')->nullable()->change();
            $table->string('contact_email')->nullable()->change();
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
