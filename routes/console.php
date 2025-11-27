<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Schedule::command('app:hotel-booking-updates')
    //->cron('59 23 * * *')
    ->everyMinute()
    ->timezone('Asia/Manila')
    //->emailOutputTo(['alocarinas@oneoverzero.com.ph', 'wong@oneoverzero.com'])
    ->emailOutputTo(['leonardbiano2@gmail.com'])
    ->runInBackground()
    ->onOneServer();
