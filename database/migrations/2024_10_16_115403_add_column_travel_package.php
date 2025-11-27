<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnTravelPackage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('travelPackages', function (Blueprint $table) {
            $table->longText('accommodation')->after('tourSubCategory');
            $table->longText('transportation')->after('accommodation');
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
            $table->dropColumn('accommodation');
            $table->dropColumn('transportation');
        });
    }
}
