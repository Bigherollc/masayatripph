<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnsInHotelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['address1', 'address2', 'postalCode', 'subdomain']);

            $table->string('contactPerson')->after('hotelName');
            $table->string('contactNumber')->after('contactPerson')->change();
            $table->string('email')->after('contactNumber');
            $table->string('address')->after('email');
            $table->string('city')->after('address')->change();
            $table->string('country')->after('city');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hotels', function (Blueprint $table) {
            //
        });
    }
}
