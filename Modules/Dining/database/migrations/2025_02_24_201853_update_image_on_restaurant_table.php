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
            // image
            $table->string('image')->nullable()->change();
            $table->string('image_path')->nullable()->change();
            // contract
            $table->string('contract_file')->nullable()->change();
            $table->string('contract_file_path')->nullable()->change();
            $table->string('contract_expiration')->nullable()->change();
            // contact
            $table->string('contact_person')->nullable()->change();
            $table->string('contact_number')->nullable()->change();
            $table->string('contact_email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant', function (Blueprint $table) {
            $table->dropColumn('image');
            $table->dropColumn('image_path');
            $table->dropColumn('contract_file');
            $table->dropColumn('contract_file_path');
            $table->dropColumn('contract_expiration');
            $table->dropColumn('contact_person');
            $table->dropColumn('contact_number');
            $table->dropColumn('contact_email');
        });
    }
};
