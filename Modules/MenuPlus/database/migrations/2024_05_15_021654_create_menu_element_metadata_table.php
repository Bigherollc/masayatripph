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
        Schema::create('menu_element_metadata', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_element_id')->constrained('menu_elements')->cascadeOnDelete();
            $table->string('name');
            $table->longText('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_element_metadata');
    }
};
