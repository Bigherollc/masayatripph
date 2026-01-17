<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class ImportTranslations extends Command
{
    protected $signature = 'translations:import {locale}';
    protected $description = 'Import translations from lang/{locale}/*.php to translations table';

    public function handle()
    {
        $locale = $this->argument('locale');

        $files = ['auth', 'messages', 'pagination', 'passwords', 'validation'];

        foreach ($files as $file) {
            $path = resource_path("lang/{$locale}/{$file}.php");
            $this->importTranslations($path, $locale, $file);
        }
    }

    public function importTranslations($file, $locale, $namespace)
    {
        if (!file_exists($file)) {
            $this->warn("File not found: $file");
            return;
        }

        $translations = include $file;
        $flattened = Arr::dot($translations);

        foreach ($flattened as $key => $value) {
            if(gettype($value) === 'array') {
                
                foreach ($value as $subKey => $subValue) {
                    $translationKey = "{$namespace}.{$key}.{$subKey}";
                    DB::table('translations')->updateOrInsert(
                        ['from' => $translationKey, 'locale' => $locale],
                        ['to' => $subValue]
                    );
                }
             
            } else {
                DB::table('translations')->updateOrInsert(
                    ['from' => $namespace . '.' . $key, 'locale' => $locale],
                    ['to' => $value]
                );
            }
            
        }

        $this->info("Imported " . count($flattened) . " translations from {$namespace}.php");
    }
}
