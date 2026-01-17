<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Preference\Models\Translation;

class AutoTranslateLanguageService
{
    private GoogleTranslateService $translator;

    public function __construct(GoogleTranslateService $translator)
    {
        $this->translator = $translator;
    }

    /**
     * Auto-translate all English translations to a new language
     *
     * @param string $targetLocale The target language code (e.g., 'ko', 'ja', 'vi')
     * @param string $sourceLocale The source language code (default: 'en')
     * @return array Statistics about the translation process
     */
    public function translateAllToNewLanguage(string $targetLocale, string $sourceLocale = 'en'): array
    {
        $startTime = microtime(true);
        $stats = [
            'total' => 0,
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
            'duration' => 0
        ];

        // Check if Google Translate is configured
        if (!$this->translator->isConfigured()) {
            Log::error('Google Translate API is not configured. Please set GOOGLE_TRANSLATE_API_KEY in .env file.');
            return $stats;
        }

        try {
            // Get all translations from source language (English)
            $sourceTranslations = Translation::where('locale', $sourceLocale)->get();
            
            if ($sourceTranslations->isEmpty()) {
                Log::warning("No source translations found for locale: {$sourceLocale}");
                return $stats;
            }

            $stats['total'] = $sourceTranslations->count();
            Log::info("Starting auto-translation: {$stats['total']} translations from {$sourceLocale} to {$targetLocale}");

            // Prepare texts for batch translation
            $textsToTranslate = [];
            $translationKeys = [];
            
            foreach ($sourceTranslations as $translation) {
                // Check if translation already exists for target language
                $exists = Translation::where('from', $translation->from)
                    ->where('locale', $targetLocale)
                    ->exists();
                
                if ($exists) {
                    $stats['skipped']++;
                    continue;
                }
                
                $textsToTranslate[] = $translation->to;
                $translationKeys[] = $translation->from;
            }

            if (empty($textsToTranslate)) {
                Log::info("All translations already exist for locale: {$targetLocale}");
                return $stats;
            }

            Log::info("Translating " . count($textsToTranslate) . " new translations...");

            // Translate in batches using Google Translate API
            $translatedTexts = $this->translator->translateBatch(
                $textsToTranslate,
                $this->normalizeLocale($targetLocale),
                $this->normalizeLocale($sourceLocale)
            );

            // Save translated texts to database
            $savedCount = 0;
            foreach ($translationKeys as $index => $key) {
                $originalText = $textsToTranslate[$index];
                $translatedText = $translatedTexts[$originalText] ?? $originalText;

                try {
                    Translation::create([
                        'from' => $key,
                        'to' => $translatedText,
                        'locale' => $targetLocale,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    $stats['success']++;
                    $savedCount++;
                    
                    // Log progress every 100 translations
                    if ($savedCount % 100 === 0) {
                        Log::info("Progress: {$savedCount}/" . count($textsToTranslate) . " translations saved");
                    }
                    
                } catch (\Exception $e) {
                    $stats['failed']++;
                    Log::error("Failed to save translation for key: {$key}", [
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Clear translation cache for the new language
            $this->clearCache($targetLocale);

            $stats['duration'] = round(microtime(true) - $startTime, 2);
            
            Log::info("Auto-translation completed", $stats);

        } catch (\Exception $e) {
            Log::error("Auto-translation failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        return $stats;
    }

    /**
     * Normalize locale codes for Google Translate API
     *
     * @param string $locale
     * @return string
     */
    private function normalizeLocale(string $locale): string
    {
        $localeMap = [
            'fil' => 'tl',  // Filipino -> Tagalog
            'zh' => 'zh-CN', // Chinese Simplified
            'ja' => 'ja',
            'ko' => 'ko',
            'id' => 'id',   // Indonesian
            'vi' => 'vi',   // Vietnamese
            'th' => 'th',   // Thai
            'es' => 'es',   // Spanish
            'fr' => 'fr',   // French
            'de' => 'de',   // German
        ];

        return $localeMap[$locale] ?? $locale;
    }

    /**
     * Clear translation cache for a specific locale
     *
     * @param string $locale
     * @return void
     */
    private function clearCache(string $locale): void
    {
        try {
            clear_translation_cache($locale);
            Log::info("Translation cache cleared for locale: {$locale}");
        } catch (\Exception $e) {
            Log::warning("Failed to clear translation cache", [
                'locale' => $locale,
                'error' => $e->getMessage()
            ]);
        }
    }
}
