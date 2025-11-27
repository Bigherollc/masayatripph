<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->references('id')->on('hotels');
            $table->foreignId('roomTypeId')->references('id')->on('roomTypes');
            $table->date('fromDate');
            $table->date('toDate');
            $table->integer('allocation');
            $table->integer('noOfPax');
            $table->float('contractPrice', 8);
            $table->decimal('markupPercentage', 8, 2);
            $table->float('sellingPrice', 8);
            $table->decimal('masayaPoints', 8, 2);
            $table->string('highlight');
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
        Schema::dropIfExists('rooms');
    }
}
