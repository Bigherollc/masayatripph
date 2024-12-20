<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCheckinAndCheckoutDetailsInTransactionhoteldetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactionHotelDetails', function (Blueprint $table) {
            $table->date('checkIn')->nullable()->after('roomId');
            $table->date('checkOut')->nullable()->after('checkIn');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactionHotelDetails', function (Blueprint $table) {
            //
        });
    }
}
