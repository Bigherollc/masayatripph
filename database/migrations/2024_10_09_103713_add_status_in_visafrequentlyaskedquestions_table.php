<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusInVisafrequentlyaskedquestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('visaFrequentlyAskedQuestions', function (Blueprint $table) {
            $table->boolean('status')->after('answer');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('visaFrequentlyAskedQuestions', function (Blueprint $table) {
            //
        });
    }
}
