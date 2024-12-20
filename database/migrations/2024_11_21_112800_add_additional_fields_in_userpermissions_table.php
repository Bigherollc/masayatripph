<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsInUserpermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('userPermissions', function (Blueprint $table) {
            $table->boolean('diningCreate')->after('travelDelete');
            $table->boolean('diningRead')->after('diningCreate');
            $table->boolean('diningUpdate')->after('diningRead');
            $table->boolean('diningDelete')->after('diningUpdate');
            
            $table->boolean('transportationCreate')->after('diningDelete');
            $table->boolean('transportationRead')->after('transportationCreate');
            $table->boolean('transportationUpdate')->after('transportationRead');
            $table->boolean('transportationDelete')->after('transportationUpdate');

            $table->boolean('visaCreate')->after('transportationDelete');
            $table->boolean('visaRead')->after('visaCreate');
            $table->boolean('visaUpdate')->after('visaRead');
            $table->boolean('visaDelete')->after('visaUpdate');

            $table->boolean('voucherCreate')->after('visaDelete');
            $table->boolean('voucherRead')->after('voucherCreate');
            $table->boolean('voucherUpdate')->after('voucherRead');
            $table->boolean('voucherDelete')->after('voucherUpdate');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('userPermissions', function (Blueprint $table) {
            //
        });
    }
}
