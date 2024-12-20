<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToRoomTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('roomTypes', function (Blueprint $table) {
            $table->string('bedConfiguration')->nullable()->after('status');
            $table->text('description')->nullable()->after('bedConfiguration');
            $table->integer('minimumOccupants')->nullable()->after('description');
            $table->integer('maximumOccupants')->nullable()->after('minimumOccupants');
            $table->integer('adultMax')->nullable()->after('maximumOccupants');
            $table->integer('childMax')->nullable()->after('adultMax');
        });
    }

    public function down()
    {
        Schema::table('roomTypes', function (Blueprint $table) {
            $table->dropColumn('bedConfiguration');
            $table->dropColumn('description');
            $table->dropColumn('minimumOccupants');
            $table->dropColumn('maximumOccupants');
            $table->dropColumn('adultMax');
            $table->dropColumn('childMax');
        });
    }
}
