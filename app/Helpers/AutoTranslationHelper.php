<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AutoTranslationHelper
{
    /**
     * Auto-translate text with caching
     */
    public static function translate($text, $locale = null, $context = 'general')
    {
        if (empty($text)) {
            return $text;
        }

        // Trim whitespace from input text
        $text = trim($text);
        
        if (empty($text)) {
            return $text;
        }

        $locale = $locale ?: app()->getLocale();
        
        // Return original text if locale is English
        if ($locale === 'en') {
            return $text;
        }

        // Check cache first
        $cacheKey = "auto_trans_{$locale}_{$context}_" . md5($text);
        $cached = Cache::get($cacheKey);
        
        if ($cached !== null) {
            return $cached;
        }
        
        // Perform actual translation
        $translation = self::performTranslation($text, $locale);
        
        // Cache the translation for 30 days
        if ($translation && $translation !== $text) {
            Cache::put($cacheKey, $translation, now()->addDays(30));
            return $translation;
        }
        
        // Return original text if translation fails
        return $text;
    }

    /**
     * Perform the actual Google Translate
     */
    private static function performTranslation($text, $locale)
    {
        try {
            // Map locales to Google Translate language codes
            $localeMap = [
                'fil' => 'tl', // Filipino (Tagalog)
                'ja' => 'ja',  // Japanese
                'ko' => 'ko',  // Korean
                'zh' => 'zh',  // Chinese
                'es' => 'es',  // Spanish
                'fr' => 'fr',  // French
            ];

            $targetLang = $localeMap[$locale] ?? $locale;

            // Use Stichoza Google Translate package
            if (class_exists('\Stichoza\GoogleTranslate\GoogleTranslate')) {
                $tr = new \Stichoza\GoogleTranslate\GoogleTranslate();
                
                // Fix SSL certificate path for Windows/Laragon
                $certPath = 'C:\laragon\etc\ssl\cacert.pem';
                if (file_exists($certPath)) {
                    $tr->setOptions([
                        'verify' => $certPath,
                    ]);
                }
                
                $tr->setSource('en')->setTarget($targetLang);
                
                // For proper nouns that might not translate, try different approaches
                $translation = $tr->translate($text);
                
                // Always try word-by-word translation for better results
                if (str_contains($text, ' ')) {
                    $words = explode(' ', $text);
                    $translatedWords = [];
                    $hasAnyTranslation = false;
                    
                    foreach ($words as $word) {
                        $word = trim($word);
                        if (empty($word)) continue;
                        
                        try {
                            // Try Google Translate for the individual word
                            $wordTranslation = $tr->translate($word);
                            
                            // Special handling for Filipino - force translation of common English words used in hospitality
                            if ($targetLang === 'tl' && $wordTranslation === $word) {
                                $filipinoTranslations = [
                                    'Hotel' => 'Hotel',
                                    'Resort' => 'Resort', 
                                    'Inn' => 'Tuluyan',
                                    'Lodge' => 'Tahanan',
                                    'Beach' => 'Dalampasigan',
                                    'Grand' => 'Dakila',
                                    'Royal' => 'Hari',
                                    'Palace' => 'Palasyo',
                                    'Crystal' => 'Kristal',
                                    'Sand' => 'Buhangin',
                                    'Suites' => 'Suites',
                                    'Apartments' => 'Apartment'
                                ];
                                
                                if (isset($filipinoTranslations[$word])) {
                                    $wordTranslation = $filipinoTranslations[$word];
                                }
                            }
                            
                            // Special handling for Chinese - ensure proper hospitality translations
                            if ($targetLang === 'zh' && ($wordTranslation === $word || $wordTranslation === '采取')) {
                                $chineseTranslations = [
                                    'Hotel' => '酒店',
                                    'Resort' => '度假村',
                                    'Inn' => '客栈',
                                    'Lodge' => '旅馆',
                                    'Beach' => '海滩',
                                    'Grand' => '大',
                                    'Royal' => '皇家',
                                    'Palace' => '宫殿',
                                    'Crystal' => '水晶',
                                    'Sand' => '沙',
                                    'Suites' => '套房',
                                    'Apartments' => '公寓',
                                    'Masaya' => '快乐' // Happy in Chinese
                                ];
                                
                                if (isset($chineseTranslations[$word])) {
                                    $wordTranslation = $chineseTranslations[$word];
                                }
                            }
                            
                            // If the word didn't translate, try lowercase version
                            if ($wordTranslation === $word) {
                                $lowerWordTranslation = $tr->translate(strtolower($word));
                                if ($lowerWordTranslation !== strtolower($word)) {
                                    // Capitalize first letter to match original
                                    $wordTranslation = ucfirst($lowerWordTranslation);
                                }
                            }
                            
                            // Track if any word was actually translated differently
                            if ($wordTranslation !== $word) {
                                $hasAnyTranslation = true;
                            }
                            
                            $translatedWords[] = $wordTranslation;
                        } catch (\Exception $e) {
                            $translatedWords[] = $word; // Keep original if translation fails
                        }
                    }
                    
                    $wordByWordTranslation = implode(' ', $translatedWords);
                    
                    // Use word-by-word translation if any word was actually translated
                    if ($hasAnyTranslation || $wordByWordTranslation !== $text) {
                        $translation = $wordByWordTranslation;
                    }
                }
                
                // If still no translation and it contains common hotel/resort words, force translation
                if ($translation === $text) {
                    $hotelWords = ['Hotel', 'Resort', 'Inn', 'Lodge', 'Suites', 'Apartments', 'Beach', 'Grand', 'Royal', 'Palace', 'Crystal', 'Sand'];
                    
                    foreach ($hotelWords as $hotelWord) {
                        if (stripos($text, $hotelWord) !== false) {
                            // Replace the hotel word with its translation and keep the rest
                            $wordTranslation = $tr->translate($hotelWord);
                            $translation = str_ireplace($hotelWord, $wordTranslation, $text);
                            break;
                        }
                    }
                }
                
                Log::info("Translation: '{$text}' -> '{$translation}' ({$locale})");
                
                return $translation;
            } else {
                Log::error("Google Translate package not found");
                return $text;
            }

        } catch (\Exception $e) {
            Log::warning("Translation failed for '{$text}' to {$locale}: " . $e->getMessage());
            return $text;
        }
    }

    /**
     * Alias for translate method (for Blade directives)
     */
    public static function translateImmediate($text, $locale = null, $context = 'general')
    {
        return self::translate($text, $locale, $context);
    }

    /**
     * Pre-translate common terms
     */
    public static function preTranslateCommonTerms()
    {
        $commonTerms = [
            // Cities
            'Manila', 'Cebu', 'Davao', 'Iloilo', 'Baguio', 'Boracay', 'Palawan',
            'Tokyo', 'Osaka', 'Kyoto', 'Seoul', 'Busan', 'Singapore', 'Bangkok',
            
            // Countries
            'Philippines', 'Japan', 'South Korea', 'Singapore', 'Thailand',
            'Malaysia', 'Indonesia', 'Vietnam', 'Taiwan', 'Hong Kong',
            
            // Hotel types
            'Resort', 'Hotel', 'Inn', 'Lodge', 'Suites', 'Apartments'
        ];

        $locales = ['fil', 'ja', 'ko', 'zh'];

        foreach ($locales as $locale) {
            foreach ($commonTerms as $term) {
                self::translate($term, $locale);
            }
        }
        
        Log::info('Pre-translation completed for common terms');
    }
}
