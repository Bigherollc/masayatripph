<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTravelPackages extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('travelPackages', function (Blueprint $table) {
            $table->foreignId('merchantId')->after('voucherId')->nullable()->references('id')->on('merchants');
            $table->string('touristCategory')->after('merchantId')->nullable();
            $table->string('tourCategory')->after('touristCategory')->nullable();
            $table->string('tourSubCategory')->after('tourCategory')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('travelPackages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('merchantId');
            $table->dropColumn('touristCategory');
            $table->dropColumn('tourCategory');
            $table->dropColumn('tourSubCategory');
        });
    }
}
