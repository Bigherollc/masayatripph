<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutoTranslateLanguageService;
use Modules\Preference\Models\Language;

class AutoTranslateLanguage extends Command
{
    protected $signature = 'translations:auto-translate 
                            {locale : The target language code to translate to (e.g., ko, ja, vi)}
                            {--source=en : The source language code to translate from}';
    
    protected $description = 'Automatically translate all translations from source language to target language using Google Translate (Free, no API key needed)';

    private AutoTranslateLanguageService $translator;

    public function __construct()
    {
        parent::__construct();
        $this->translator = new AutoTranslateLanguageService();
    }

    public function handle()
    {
        $targetLocale = $this->argument('locale');
        $sourceLocale = $this->option('source');

        // Verify target language exists
        $language = Language::where('locale', $targetLocale)->first();
        if (!$language) {
            $this->error("Language with locale '{$targetLocale}' not found in database.");
            return 1;
        }

        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("🌍 Starting Auto-Translation");
        $this->info("   Language: {$language->name} ({$targetLocale})");
        $this->info("   Source: {$sourceLocale}");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->newLine();

        // Start translation
        $stats = $this->translator->translateAllToNewLanguage($targetLocale, $sourceLocale);

        // Display results
        $this->newLine();
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("✅ Auto-Translation Completed!");
        $this->newLine();
        $this->line("  📊 Statistics:");
        $this->line("     Total Source Translations: {$stats['total']}");
        $this->line("     Successfully Translated: {$stats['success']}");
        
        if ($stats['skipped'] > 0) {
            $this->line("     Skipped (Already Exist): {$stats['skipped']}");
        }
        
        if ($stats['failed'] > 0) {
            $this->line("     Failed: {$stats['failed']}");
        }
        
        $this->line("     Duration: {$stats['duration']} seconds");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        if ($stats['success'] > 0) {
            $this->newLine();
            $this->info("🎉 {$stats['success']} translations are now available for {$language->name}!");
        }

        return 0;
    }
}
