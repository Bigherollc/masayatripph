<?php

namespace Modules\MailTemplates\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class MakeMail extends Command
{
    /**
     * The console command description.
     */
    protected $description = 'Create a new mailable class inside this module';
    protected $name = 'module:make-mail';
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $module = 'MailTemplates';
        $filename = "{$name}.php";

        $defaultPath = app_path("Mail/{$filename}");
        $modulePath = config('mailtemplates.mailables_dir');
        $moduleFile = "{$modulePath}{$filename}";

        // Call artisan normally (file gets generated in app/Mail)
        $params = ['name' => $name];
        if ($markdown = $this->option('markdown')) {
            $params['--markdown'] = $markdown;
        }
        if ($this->option('force')) {
            $params['--force'] = true;
        }
        Artisan::call('make:mail', $params);

        // Move the file into the module
        if (File::exists($defaultPath)) {
            File::ensureDirectoryExists($modulePath);
            File::move($defaultPath, $moduleFile);

            // Fix namespace
            $content = File::get($moduleFile);
            $updatedContent = str_replace(
                'namespace App\Mail;',
                "namespace Modules\\{$module}\\Mail;",
                $content
            );
            File::put($moduleFile, $updatedContent);

            $this->info("Mailable {$name} moved to module and namespace updated.");
        } else {
            $this->error("Failed: File was not generated in app/Mail/.");
        }

    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['name', InputArgument::REQUIRED, 'The name of the mailable class.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            ['markdown', null, InputOption::VALUE_OPTIONAL, 'Create a new Markdown template for the mailable'],
            ['force', null, InputOption::VALUE_NONE, 'Overwrite any existing mailable'],
        ];
    }
}
