<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFieldsToNullableInRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->integer('availability')->nullable()->change();
            $table->float('contractPrice', 8)->nullable()->change();
            $table->decimal('markupPercentage', 8, 2)->nullable()->change();
            $table->decimal('masayaPoints', 8, 2)->nullable()->change();
            $table->string('highlight')->nullable()->change();
            $table->boolean('status')->default(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rooms', function (Blueprint $table) {
            //
        });
    }
}
