<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration {
    public function up(): void
    {
        // Add soft deletes to hotels
        Schema::table('hotels', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        // Remove soft delete columns
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
