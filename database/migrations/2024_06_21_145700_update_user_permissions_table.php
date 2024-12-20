<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateUserPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('userPermissions', function (Blueprint $table) {
    
            $table->dropForeign(['permissionId']);

            $table->dropColumn('permissionId');

            $table->boolean('userCreate')->default(false)->after('userTypeId');
            $table->boolean('userRead')->default(false)->after('userCreate');
            $table->boolean('userUpdate')->default(false)->after('userRead');
            $table->boolean('userDelete')->default(false)->after('userUpdate');
            $table->boolean('hotelCreate')->default(false)->after('userDelete');
            $table->boolean('hotelRead')->default(false)->after('hotelCreate');
            $table->boolean('hotelUpdate')->default(false)->after('hotelRead');
            $table->boolean('hotelDelete')->default(false)->after('hotelUpdate');
            $table->boolean('transactionCreate')->default(false)->after('hotelDelete');
            $table->boolean('transactionRead')->default(false)->after('transactionCreate');
            $table->boolean('transactionUpdate')->default(false)->after('transactionRead');
            $table->boolean('transactionDelete')->default(false)->after('transactionUpdate');
            $table->boolean('travelCreate')->default(false)->after('transactionDelete');
            $table->boolean('travelRead')->default(false)->after('travelCreate');
            $table->boolean('travelUpdate')->default(false)->after('travelRead');
            $table->boolean('travelDelete')->default(false)->after('travelUpdate');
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
            // Reverse the changes
            $table->dropColumn([
                'userCreate', 'userRead', 'userUpdate', 'userDelete',
                'hotelCreate', 'hotelRead', 'hotelUpdate', 'hotelDelete',
                'transactionCreate', 'transactionRead', 'transactionUpdate', 'transactionDelete',
                'travelCreate', 'travelRead', 'travelUpdate', 'travelDelete'
            ]);

            // Optionally add the foreign key constraint back
            // $table->unsignedBigInteger('permissionId');
            // $table->foreign('permissionId')->references('id')->on('permissions')->onDelete('cascade');
        });
    }
}


