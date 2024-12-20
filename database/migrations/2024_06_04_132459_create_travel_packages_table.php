<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTravelPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('travelPackages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travelAgencyId')->constrained('travelAgencies'); 
            $table->string('packageName');
            $table->string('packageDescription');
            $table->string('contactPerson');
            $table->string('contactNumber');
            $table->string('city');
            $table->string('country');
            $table->integer('noOfPax');
            $table->float('contractPrice');
            $table->string('markupPercentage');
            $table->float('sellingPrice');
            $table->string('highlight');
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
        Schema::dropIfExists('travel_packages');
    }
}
