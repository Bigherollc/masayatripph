<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EditCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['hotelId']);
            $table->dropColumn([
                'mobileNumber',
                'hotelId',
                'email_verified_at',
                'password',
                'status',
                'isLoggedIn',
                'remember_token',
            ]);

            $table->foreignId('userId')->constrained('users')->onDelete('cascade')->after('id');
            $table->string('city')->nullable()->after('userId');
            $table->string('country')->nullable()->after('city');
            $table->date('birthday')->nullable()->after('country');
            $table->string('passport')->nullable()->after('birthday');
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            // Adding the dropped columns back
            $table->string('mobileNumber')->nullable();
            $table->unsignedBigInteger('hotelId')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('status')->nullable();
            $table->boolean('isLoggedIn')->default(false);
            $table->rememberToken();
            $table->foreign('hotelId')->references('id')->on('hotels')->onDelete('cascade');
            $table->dropColumn(['city', 'country', 'birthday', 'password', 'userId']);
            $table->dropForeign(['userId']);

        });
    }
}
