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
        Schema::create('travel_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_package_id')->constrained('travelPackages')->onDelete('cascade');
            $table->integer('availability')->nullable();
            $table->date('date');
            $table->string('currency')->nullable();
            $table->float('contract_price')->nullable();
            $table->decimal('markup_percentage', 8, 2)->nullable();
            $table->float('selling_price');
            $table->decimal('points', 8, 2)->nullable();
            $table->string('highlight')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_rates');
    }
};
