<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelUserReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotelUserReviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->references('id')->on('hotels');
            $table->foreignId('userId')->references('id')->on('users');
            $table->string('review');
            $table->char('cleanliness', 1);
            $table->char('facilities', 1);
            $table->char('valueForMoney', 1);
            $table->char('service', 1);
            $table->char('location', 1);
            $table->boolean('status')->default(0)->comment('1 = active, 0 = inactive');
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
        Schema::dropIfExists('hotel_user_reviews');
    }
}
