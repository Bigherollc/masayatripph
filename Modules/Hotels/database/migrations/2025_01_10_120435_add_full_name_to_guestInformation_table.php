<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
        Schema::table('guestInformation', function (Blueprint $table) {
            $table->string('fullName')->nullable()->after('transactionId');
        });

        DB::table('guestInformation')->update([
            'fullName' => DB::raw("CONCAT(firstName, ' ', lastName)")
        ]);

        Schema::table('guestInformation', function (Blueprint $table) {
            $table->dropColumn('firstName');
            $table->dropColumn('lastName');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guestInformation', function (Blueprint $table) {
            $table->dropColumn('full_name');
            $table->string('firstName');
            $table->string('lastName');
        });
    }
};
