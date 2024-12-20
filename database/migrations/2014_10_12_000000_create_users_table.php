<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName');
            $table->string('mobileNumber')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->foreignId('userTypeId')->constrained('userTypes'); 
            $table->rememberToken();
            $table->timestamps();
        });

        DB::table('users')->insert([
            'firstName' => 'One Over Zero',
            'lastName' => 'Admin',
            'mobileNumber' => '09123456789',
            'email' => 'admin@oneoverzero.com',
            'password' => bcrypt('admin4one'),
            'userTypeId' => 1,
            'created_at' => Carbon::now(),
        ]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
