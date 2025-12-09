<?php

namespace App\Console\Commands;

use App\Mail\BirthdayGreeting;
use App\Models\Customer;
use App\Services\MasayaPointService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Mail;
use Modules\MasayaPoints\Models\MasayaPointsSetting;

class MasayaPoint extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:masaya-point';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */

    public function handle()
    {
        $today = Carbon::today()->format('m-d');
        $customers = Customer::with('user')->whereRaw("DATE_FORMAT(birthday, '%m-%d') = ?", [$today])->get();

        $settings = MasayaPointsSetting::find(1);

        if ($settings) {
            foreach ($customers as $key => $customer) {
                MasayaPointService::setPoints($customer->userId, $settings->birthday_reward, "Birthday Reward");
                $customer->masaya_points += $customer->masaya_points + $settings->birthday_reward;
                $customer->save();

                try {
                    Mail::to($customer->user->email)->send(new BirthdayGreeting($customer->user));
                } catch (\Exception $th) {
                    //throw $th;
                }
            }
        }
    }
}
