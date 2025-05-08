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

        $payload['mail_host'] = env('MAIL_HOST');
        $payload['mail_port'] = env('MAIL_PORT');
        $payload['mail_username'] = env('MAIL_USERNAME');
        $payload['mail_password'] = env('MAIL_PASSWORD');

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
