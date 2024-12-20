<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoomTypeIdInHoteluserreviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotelUserReviews', function (Blueprint $table) {
            $table->foreignId('roomTypeId')->nullable()->after('userId')->constrained('roomTypes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotelUserReviews', function (Blueprint $table) {
            //
        });
    }
}
