<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTravelAgenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('travelAgencies', function (Blueprint $table) {
            $table->id();
            $table->string('travelAgency');
            $table->string('contactPerson');
            $table->string('contactNumber');
            $table->string('email');
            $table->string('address');
            $table->string('city');
            $table->string('country');
            $table->string('status');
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
        Schema::dropIfExists('travelAgencies');
    }
}
