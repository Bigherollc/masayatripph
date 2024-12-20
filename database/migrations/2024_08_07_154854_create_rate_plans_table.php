<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ratePlans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->references('id')->on('hotels');
            $table->string('planName');
            $table->date('validFrom');
            $table->date('validUntil');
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
        Schema::dropIfExists('ratePlans');
    }
}
