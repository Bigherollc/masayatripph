<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLastNameInHotelContactPersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotelContactPersons', function (Blueprint $table) {
            $table->renameColumn('name', 'firstName');
            $table->string('lastName')->after('firstName');
            $table->string('designation')->after('lastName');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotelContactPersons', function (Blueprint $table) {
            //
        });
    }
}
