<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\AutoTranslationHelper;

class PreTranslateCommonTerms extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'translate:preload {--locale=all}';

    /**
     * The console command description.
     */
    protected $description = 'Pre-translate common terms like cities, countries, and hotel names';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting pre-translation of common terms...');

        try {
            AutoTranslationHelper::preTranslateCommonTerms();
            $this->info('✅ Common terms have been pre-translated and cached.');
        } catch (\Exception $e) {
            $this->error('❌ Pre-translation failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
