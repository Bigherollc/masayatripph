<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTravelPackage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('travelPackages', function (Blueprint $table) {
            $table->foreignId('voucherId')->after('id')->nullable()->references('id')->on('vouchers');

            $table->dropConstrainedForeignId('travelAgencyId');
            $table->dropColumn('packageName');
            $table->dropColumn('packageDescription');
            $table->dropColumn('contactPerson');
            $table->dropColumn('contactNumber');
            $table->dropColumn('city');
            $table->dropColumn('country');
            $table->dropColumn('noOfPax');
            $table->dropColumn('contractPrice');
            $table->dropColumn('markupPercentage');
            $table->dropColumn('sellingPrice');
            $table->dropColumn('highlight');
            $table->dropColumn('status');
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
            $table->foreignId('voucherId')->references('id')->on('vouchers');

            $table->dropColumn('packageName');
            $table->dropColumn('packageDescription');
            $table->dropColumn('contactPerson');
            $table->dropColumn('contactNumber');
            $table->dropColumn('city');
            $table->dropColumn('country');
            $table->dropColumn('noOfPax');
            $table->dropColumn('contractPrice');
            $table->dropColumn('markupPercentage');
            $table->dropColumn('sellingPrice');
            $table->dropColumn('highlight');
            $table->dropColumn('status');
        });
    }
}
