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
        Schema::create('masaya_points_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('from_points')->default(0);
            $table->integer('to_points')->default(0);
            $table->integer('increment_points_by')->default(1000);
            $table->float('extra_points_granted')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masaya_points_prices');
    }
};
