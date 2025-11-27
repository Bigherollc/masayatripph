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
            $table->string('contact_person')->nullable()->after('name');
            $table->string('contact_number')->nullable()->after('contact_person');
            $table->string('contact_email')->nullable()->after('contact_number');
            $table->string('contract_file')->nullable()->after('contract_expiration');
            $table->string('contract_file_path')->nullable()->after('contract_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant', function (Blueprint $table) {
            $table->dropColumn('contact_person');
            $table->dropColumn('contact_number');
            $table->dropColumn('contact_email');
            $table->dropColumn('contract_file');
            $table->dropColumn('contract_file_path');
        });
    }
};
