<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Modules\Preference\Models\Language;
use Modules\Preference\Models\Translation;
use App\Services\AutoTranslateLanguageService;

/**
 * Import/Generate translations for all active languages
 * 
 * This command intelligently handles translations:
 * 1. If static files exist, imports them
 * 2. For languages without files, auto-translates from English using Google Translate
 * 3. Ensures all active languages have complete translations
 * 
 * Usage Examples:
 * - Import/generate all languages: php artisan translations:import
 * - Import specific language: php artisan translations:import en
 * - Force regenerate: php artisan translations:import --force
 */
class ImportTranslations extends Command
{
    protected $signature = 'translations:import 
                            {locale? : The locale to import (e.g., en, fil, zh). Leave empty to import all active languages}
                            {--file= : Specific file to import (e.g., messages, auth). Leave empty to import all files}
                            {--force : Force reimport even if translations exist}
                            {--auto-translate : Auto-translate missing languages using Google Translate}';
    
    protected $description = 'Import translations from files and auto-generate for languages without files';

    private AutoTranslateLanguageService $autoTranslator;

    public function __construct(AutoTranslateLanguageService $autoTranslator)
    {
        parent::__construct();
        $this->autoTranslator = $autoTranslator;
    }

    public function handle()
    {
        $locale = $this->argument('locale');
        $specificFile = $this->option('file');
        $force = $this->option('force');
        $autoTranslate = $this->option('auto-translate');

        // Get locales to import
        $locales = $locale ? [$locale] : $this->getActiveLocales();

        if (empty($locales)) {
            $this->error('No active languages found. Please add languages in the admin panel first.');
            return 1;
        }

        $this->info('Starting translation import/generation...');
        $this->newLine();

        $totalImported = 0;
        $totalSkipped = 0;
        $totalAutoTranslated = 0;

        foreach ($locales as $currentLocale) {
            $this->info("Processing locale: {$currentLocale}");
            
            $langPath = resource_path("lang/{$currentLocale}");
            
            // Check if static files exist
            if (is_dir($langPath)) {
                // Import from static files
                $this->line("  ✓ Found static files, importing...");
                
                $files = $specificFile 
                    ? [$specificFile . '.php'] 
                    : glob($langPath . '/*.php');

                foreach ($files as $filePath) {
                    $filename = is_string($filePath) ? basename($filePath, '.php') : $specificFile;
                    $fullPath = is_string($filePath) ? $filePath : $langPath . '/' . $filePath;
                    
                    if (!file_exists($fullPath)) {
                        $this->warn("  ⚠️  File not found: {$fullPath}");
                        continue;
                    }

                    $result = $this->importTranslationFile($fullPath, $currentLocale, $filename, $force);
                    $totalImported += $result['imported'];
                    $totalSkipped += $result['skipped'];
                }
            } else {
                // No static files - use auto-translation if enabled
                if ($autoTranslate || $this->confirm("  No static files found for {$currentLocale}. Auto-translate from English?", true)) {
                    $this->line("  🤖 Auto-translating from English...");
                    
                    try {
                        $stats = $this->autoTranslator->translateAllToNewLanguage($currentLocale, 'en');
                        $totalAutoTranslated += $stats['success'];
                        
                        $this->line("  ✓ Auto-translated: {$stats['success']} translations");
                        if ($stats['skipped'] > 0) {
                            $this->line("  ⏭️  Skipped: {$stats['skipped']} (already exist)");
                        }
                    } catch (\Exception $e) {
                        $this->error("  ✗ Auto-translation failed: " . $e->getMessage());
                    }
                } else {
                    $this->warn("  ⏭️  Skipped {$currentLocale} - no static files and auto-translate declined");
                }
            }

            $this->newLine();
        }

        // Clear translation cache
        $this->info('Clearing translation cache...');
        clear_translation_cache();

        // Summary
        $this->newLine();
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info("✅ Import/Generation completed!");
        if ($totalImported > 0) {
            $this->info("   Imported from files: {$totalImported} translations");
        }
        if ($totalAutoTranslated > 0) {
            $this->info("   Auto-translated: {$totalAutoTranslated} translations");
        }
        if ($totalSkipped > 0) {
            $this->info("   Skipped: {$totalSkipped} (already exist)");
        }
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        return 0;
    }

    protected function importTranslationFile($filePath, $locale, $namespace, $force = false)
    {
        $imported = 0;
        $skipped = 0;

        try {
            $translations = include $filePath;
            
            if (!is_array($translations)) {
                $this->warn("  ⚠️  Invalid translation file: {$filePath}");
                return ['imported' => 0, 'skipped' => 0];
            }

            $flattened = Arr::dot($translations);
            $bar = $this->output->createProgressBar(count($flattened));
            $bar->setFormat("  %message%\n  %current%/%max% [%bar%] %percent:3s%%");
            $bar->setMessage("Importing {$namespace}.php");

            foreach ($flattened as $key => $value) {
                // Skip if value is not a string or is empty
                if (!is_string($value) || empty($value)) {
                    $bar->advance();
                    continue;
                }

                $translationKey = $namespace . '.' . $key;

                // Check if already exists
                $exists = DB::table('translations')
                    ->where('from', $translationKey)
                    ->where('locale', $locale)
                    ->exists();

                if ($exists && !$force) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                DB::table('translations')->updateOrInsert(
                    [
                        'from' => $translationKey,
                        'locale' => $locale
                    ],
                    [
                        'to' => $value,
                        'updated_at' => now(),
                        'created_at' => now()
                    ]
                );

                $imported++;
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->line("  ✓ {$namespace}.php: {$imported} imported, {$skipped} skipped");

        } catch (\Exception $e) {
            $this->error("  ✗ Error importing {$filePath}: " . $e->getMessage());
        }

        return ['imported' => $imported, 'skipped' => $skipped];
    }

    protected function getActiveLocales()
    {
        try {
            return Language::where('is_active', true)
                ->pluck('locale')
                ->toArray();
        } catch (\Exception $e) {
            $this->error('Error fetching active languages: ' . $e->getMessage());
            return [];
        }
    }
}
