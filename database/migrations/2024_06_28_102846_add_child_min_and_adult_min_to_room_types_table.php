<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChildMinAndAdultMinToRoomTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('roomTypes', function (Blueprint $table) {
            Schema::table('roomTypes', function (Blueprint $table) {
                $table->integer('childMin')->nullable()->after('childMax');
                $table->integer('adultMin')->nullable()->after('adultMax');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('roomTypes', function (Blueprint $table) {
            $table->dropColumn('childMin');
            $table->dropColumn('adultMin');
        });
    }
}
