<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomAmenitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roomAmenities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('roomTypeId')->references('id')->on('roomTypes');
            $table->foreignId('amenityId')->references('id')->on('amenities');
            $table->boolean('isHighlight');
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
        Schema::dropIfExists('roomAmenities');
    }
}
