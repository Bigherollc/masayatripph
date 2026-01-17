<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Preference\Models\Translation;
use Modules\Preference\Models\Language;

class ExportTranslations extends Command
{
    protected $signature = 'translations:export 
                            {locale? : The locale to export (e.g., en, fil, zh). Leave empty to export all active languages}
                            {--namespace= : Export only specific namespace (e.g., messages, auth)}';
    
    protected $description = 'Export translations from database to lang files (for backup or deployment)';

    public function handle()
    {
        $locale = $this->argument('locale');
        $namespaceFilter = $this->option('namespace');

        // Get locales to export
        $locales = $locale ? [$locale] : $this->getActiveLocales();

        if (empty($locales)) {
            $this->error('No active languages found.');
            return 1;
        }

        $this->info('Starting translation export...');
        $this->newLine();

        foreach ($locales as $currentLocale) {
            $this->info("Exporting locale: {$currentLocale}");
            
            $this->exportLocale($currentLocale, $namespaceFilter);
            
            $this->newLine();
        }

        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->info('✅ Export completed!');
        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        return 0;
    }

    protected function exportLocale($locale, $namespaceFilter = null)
    {
        // Get all translations for this locale
        $query = Translation::where('locale', $locale);
        
        if ($namespaceFilter) {
            $query->where('from', 'like', $namespaceFilter . '.%');
        }
        
        $translations = $query->get();

        if ($translations->isEmpty()) {
            $this->warn("  ⚠️  No translations found for locale: {$locale}");
            return;
        }

        // Group by namespace (file)
        $grouped = [];
        foreach ($translations as $translation) {
            // Extract namespace from key (e.g., "messages.welcome" -> "messages")
            $parts = explode('.', $translation->from, 2);
            $namespace = $parts[0];
            $key = $parts[1] ?? $translation->from;

            if (!isset($grouped[$namespace])) {
                $grouped[$namespace] = [];
            }

            // Convert dot notation to nested array
            $this->setNestedValue($grouped[$namespace], $key, $translation->to);
        }

        // Create directory if not exists
        $langPath = resource_path("lang/{$locale}");
        if (!is_dir($langPath)) {
            mkdir($langPath, 0755, true);
            $this->info("  📁 Created directory: {$langPath}");
        }

        // Write each namespace to a file
        foreach ($grouped as $namespace => $data) {
            $filePath = $langPath . "/{$namespace}.php";
            
            $content = "<?php\n\nreturn " . $this->varExport($data, 1) . ";\n";
            
            file_put_contents($filePath, $content);
            
            $count = count(array_dot($data));
            $this->line("  ✓ {$namespace}.php: {$count} translations exported");
        }
    }

    protected function setNestedValue(&$array, $key, $value)
    {
        $keys = explode('.', $key);
        $current = &$array;

        foreach ($keys as $k) {
            if (!isset($current[$k]) || !is_array($current[$k])) {
                $current[$k] = [];
            }
            $current = &$current[$k];
        }

        $current = $value;
    }

    protected function varExport($var, $indent = 0)
    {
        $indentStr = str_repeat('    ', $indent);
        
        if (is_array($var)) {
            $indexed = array_keys($var) === range(0, count($var) - 1);
            $r = "[\n";
            
            foreach ($var as $key => $value) {
                $r .= $indentStr;
                if (!$indexed) {
                    $r .= var_export($key, true) . ' => ';
                }
                $r .= $this->varExport($value, $indent + 1) . ",\n";
            }
            
            $r .= str_repeat('    ', $indent - 1) . ']';
            return $r;
        }
        
        return var_export($var, true);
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
