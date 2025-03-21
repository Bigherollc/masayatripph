<?php

namespace Modules\GeneralSetting\Console;

use App\Models\GeneralSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class ResetEmailConfig extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'email:reset';

    /**
     * The console command description.
     */
    protected $description = 'Command description.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $mailSetting = GeneralSetting::firstOrNew(['category' => 'email_setting']);
        $payload = $mailSetting->payload ?? [];

        $payload['mail_host'] = "secure.emailsrvr.com";
        $payload['mail_port'] = "465";
        $payload['mail_username'] = "bookings@moizaii.com";
        $payload['mail_password'] = Crypt::encryptString("sPARROW12@@");

        $mailSetting->payload = $payload;

        $mailSetting->save();

        app()->getProvider(\Modules\GeneralSetting\Providers\GeneralSettingServiceProvider::class)->updateEmailSetting();
    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
