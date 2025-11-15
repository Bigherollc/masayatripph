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
        Schema::table('storage_settings', function (Blueprint $table) {
            $table->string('key')->nullable()->change();
            $table->string('secret')->nullable()->change();
            $table->string('bucket')->nullable()->change();
            $table->string('driver')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('storage_settings', function (Blueprint $table) {
            $table->string('key')->nullable(false)->change();
            $table->string('secret')->nullable(false)->change();
            $table->string('bucket')->nullable(false)->change();
            $table->string('driver')->nullable(false)->change();
        });
    }
};
