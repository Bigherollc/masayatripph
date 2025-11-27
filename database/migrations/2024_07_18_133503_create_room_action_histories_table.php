<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomActionHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('roomActionHistories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->references('id')->on('hotels');
            $table->foreignId('roomId')->references('id')->on('rooms');
            $table->foreignId('userId')->references('id')->on('users');
            $table->string('action');
            $table->string('description');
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
        Schema::dropIfExists('roomActionHistories');
    }
}
