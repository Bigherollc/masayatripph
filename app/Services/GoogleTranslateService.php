<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GoogleTranslateService
{
    private string $apiKey;
    private string $baseUrl = 'https://translation.googleapis.com/language/translate/v2';
    private bool $isConfigured = false;

    public function __construct()
    {
        $this->apiKey = config('services.google_translate.api_key') ?? '';
        $this->isConfigured = !empty($this->apiKey);
        
        if (!$this->isConfigured) {
            \Log::warning('Google Translate API key is not configured. Translation features will be disabled.');
        }
    }

    /**
     * Check if Google Translate is configured
     */
    public function isConfigured(): bool
    {
        return $this->isConfigured;
    }

    /**
     * Translate text from source language to target language
     *
     * @param string $text The text to translate
     * @param string $targetLanguage The target language code (e.g., 'ko', 'ja', 'zh')
     * @param string $sourceLanguage The source language code (default: 'en')
     * @return string The translated text
     */
    public function translate(string $text, string $targetLanguage, string $sourceLanguage = 'en'): string
    {
        // Check if API is configured
        if (!$this->isConfigured) {
            return $text; // Return original text if not configured
        }

        // Return original text if target language is the same as source
        if ($targetLanguage === $sourceLanguage) {
            return $text;
        }

        try {
            $response = Http::timeout(30)
                ->withOptions(['verify' => false]) // Disable SSL verification for development
                ->get($this->baseUrl, [
                    'key' => $this->apiKey,
                    'q' => $text,
                    'source' => $sourceLanguage,
                    'target' => $targetLanguage,
                    'format' => 'text'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['translations'][0]['translatedText'])) {
                    $translatedText = $data['data']['translations'][0]['translatedText'];
                    return $translatedText;
                }
            }

            Log::error('Google Translate API error', [
                'response' => $response->body(),
                'status' => $response->status()
            ]);

            // Return original text if translation fails
            return $text;

        } catch (\Exception $e) {
            Log::error('Google Translate API exception', [
                'message' => $e->getMessage(),
                'text' => $text,
                'target' => $targetLanguage
            ]);

            // Return original text if translation fails
            return $text;
        }
    }

    /**
     * Translate multiple texts at once using Google Translate batch API
     * Handles chunking for Google's 100-item limit per request
     *
     * @param array $texts Array of texts to translate
     * @param string $targetLanguage The target language code
     * @param string $sourceLanguage The source language code (default: 'en')
     * @return array Array of translated texts with original text as key
     */
    public function translateBatch(array $texts, string $targetLanguage, string $sourceLanguage = 'en'): array
    {
        // Check if API is configured
        if (!$this->isConfigured) {
            return array_combine($texts, $texts); // Return original texts
        }

        // Return original texts if target language is the same as source
        if ($targetLanguage === $sourceLanguage) {
            return array_combine($texts, $texts);
        }

        // Process all texts in chunks of 100
        return $this->translateInChunks($texts, $targetLanguage, $sourceLanguage);
    }

    /**
     * Translate texts in chunks to handle Google's 100-item limit
     *
     * @param array $texts Array of texts to translate
     * @param string $targetLanguage The target language code
     * @param string $sourceLanguage The source language code
     * @return array Array of translated texts with original text as key
     */
    private function translateInChunks(array $texts, string $targetLanguage, string $sourceLanguage): array
    {
        $maxBatchSize = 100;
        $allTranslations = [];
        $chunks = array_chunk($texts, $maxBatchSize, true);

        foreach ($chunks as $chunkIndex => $chunk) {
            $chunkTranslations = $this->translateSingleChunk($chunk, $targetLanguage, $sourceLanguage);
            $allTranslations = array_merge($allTranslations, $chunkTranslations);
        }

        return $allTranslations;
    }

    /**
     * Translate a single chunk of texts (max 100 items)
     *
     * @param array $texts Array of texts to translate (max 100)
     * @param string $targetLanguage The target language code
     * @param string $sourceLanguage The source language code
     * @return array Array of translated texts with original text as key
     */
    private function translateSingleChunk(array $texts, string $targetLanguage, string $sourceLanguage): array
    {
        $translations = [];
        
        try {
            // Use batch API request with timeout
            $response = Http::timeout(30)
                ->withOptions(['verify' => false]) // Disable SSL verification for development
                ->get($this->baseUrl, [
                    'key' => $this->apiKey,
                    'q' => array_values($texts), // Google API accepts array for batch translation
                    'source' => $sourceLanguage,
                    'target' => $targetLanguage,
                    'format' => 'text'
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['translations'])) {
                    $translationResults = $data['data']['translations'];
                    $textValues = array_values($texts);
                    
                    // Map translations back to original texts
                    foreach ($textValues as $index => $originalText) {
                        if (isset($translationResults[$index]['translatedText'])) {
                            $translatedText = $translationResults[$index]['translatedText'];
                            $translations[$originalText] = $translatedText;
                        } else {
                            $translations[$originalText] = $originalText;
                        }
                    }
                } else {
                    Log::error('Invalid chunk response structure', ['data' => $data]);
                    // Fallback to individual translations
                    foreach ($texts as $text) {
                        $translations[$text] = $this->translate($text, $targetLanguage, $sourceLanguage);
                    }
                }
            } else {
                Log::error('Chunk translation API error', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                
                // Fallback to individual translations
                foreach ($texts as $text) {
                    $translations[$text] = $this->translate($text, $targetLanguage, $sourceLanguage);
                }
            }
        } catch (\Exception $e) {
            Log::error('Chunk translation exception', [
                'message' => $e->getMessage(),
                'texts_count' => count($texts),
                'target' => $targetLanguage
            ]);
            
            // Fallback to individual translations
            foreach ($texts as $text) {
                $translations[$text] = $this->translate($text, $targetLanguage, $sourceLanguage);
            }
        }
        
        return $translations;
    }

    /**
     * Detect language of given text
     *
     * @param string $text The text to detect language for
     * @return string|null The detected language code or null if detection fails
     */
    public function detectLanguage(string $text): ?string
    {
        try {
            $response = Http::withOptions(['verify' => false])
                ->post('https://translation.googleapis.com/language/translate/v2/detect', [
                    'key' => $this->apiKey,
                    'q' => $text
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['detections'][0][0]['language'])) {
                    return $data['data']['detections'][0][0]['language'];
                }
            }

            return null;

        } catch (\Exception $e) {
            Log::error('Google Translate language detection error', [
                'message' => $e->getMessage(),
                'text' => $text
            ]);

            return null;
        }
    }

    /**
     * Get list of supported languages
     *
     * @return array Array of supported language codes and names
     */
    public function getSupportedLanguages(): array
    {
        $cacheKey = 'google_translate_supported_languages';
        
        $cachedLanguages = Cache::get($cacheKey);
        if ($cachedLanguages) {
            return $cachedLanguages;
        }

        try {
            $response = Http::withOptions(['verify' => false])
                ->get('https://translation.googleapis.com/language/translate/v2/languages', [
                    'key' => $this->apiKey,
                    'target' => 'en' // Get language names in English
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['data']['languages'])) {
                    $languages = $data['data']['languages'];
                    
                    // Cache for 7 days
                    Cache::put($cacheKey, $languages, now()->addDays(7));
                    
                    return $languages;
                }
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Google Translate supported languages error', [
                'message' => $e->getMessage()
            ]);

            return [];
        }
    }
}
