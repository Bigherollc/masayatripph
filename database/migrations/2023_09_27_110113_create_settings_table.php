<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->constrained('hotels');
            $table->string('navBarColor');
            $table->string('tabColor');
            $table->string('backgroundColor')->nullable();
            $table->string('backgroundImage')->nullable();
            $table->string('fontStyle');
            $table->string('logo');
            $table->string('banner');
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
