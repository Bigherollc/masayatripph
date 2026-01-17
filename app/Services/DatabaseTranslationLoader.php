<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Preference\Models\Translation;
use Modules\Preference\Models\Language;

class DatabaseTranslationLoader
{
    /**
     * Cache duration in minutes
     */
    protected int $cacheDuration = 1440; // 24 hours

    /**
     * Get translation from database with caching
     *
     * @param string $key
     * @param string $locale
     * @param array $replace
     * @return string|null
     */
    public function get(string $key, string $locale, array $replace = []): ?string
    {
        // Generate cache key
        $cacheKey = "translation.{$locale}.{$key}";

        // Try to get from cache first
        $translation = Cache::remember($cacheKey, $this->cacheDuration, function () use ($key, $locale) {
            return $this->getFromDatabase($key, $locale);
        });

        // If translation not found in database, return null to fall back to file
        if ($translation === null) {
            return null;
        }

        // Replace placeholders
        return $this->makeReplacements($translation, $replace);
    }

    /**
     * Get translation from database
     *
     * @param string $key
     * @param string $locale
     * @return string|null
     */
    protected function getFromDatabase(string $key, string $locale): ?string
    {
        try {
            $translation = Translation::where('from', $key)
                ->where('locale', $locale)
                ->value('to');

            return $translation;
        } catch (\Exception $e) {
            // If database query fails, return null to fall back to file
            \Log::warning("Database translation lookup failed: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Make replacements in translation string
     *
     * @param string $line
     * @param array $replace
     * @return string
     */
    protected function makeReplacements(string $line, array $replace): string
    {
        if (empty($replace)) {
            return $line;
        }

        foreach ($replace as $key => $value) {
            $line = str_replace(
                [':' . $key, ':' . strtoupper($key), ':' . ucfirst($key)],
                [$value, strtoupper($value), ucfirst($value)],
                $line
            );
        }

        return $line;
    }

    /**
     * Load all translations for a given locale
     *
     * @param string $locale
     * @return array
     */
    public function loadAll(string $locale): array
    {
        $cacheKey = "translations.all.{$locale}";

        return Cache::remember($cacheKey, $this->cacheDuration, function () use ($locale) {
            try {
                $translations = Translation::where('locale', $locale)
                    ->pluck('to', 'from')
                    ->toArray();

                return $translations;
            } catch (\Exception $e) {
                \Log::warning("Failed to load all translations for locale {$locale}: " . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get all active languages
     *
     * @return array
     */
    public function getActiveLanguages(): array
    {
        return Cache::remember('languages.active', $this->cacheDuration, function () {
            try {
                return Language::where('is_active', true)
                    ->orderBy('name')
                    ->get()
                    ->toArray();
            } catch (\Exception $e) {
                \Log::warning("Failed to load active languages: " . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Clear translation cache for a specific locale or all locales
     *
     * @param string|null $locale
     * @return void
     */
    public function clearCache(?string $locale = null): void
    {
        if ($locale) {
            Cache::forget("translations.all.{$locale}");
            // Clear individual translation cache (would need to store keys, or clear all)
            Cache::flush(); // For simplicity, flush all cache
        } else {
            Cache::flush();
        }
    }

    /**
     * Check if a translation exists in database
     *
     * @param string $key
     * @param string $locale
     * @return bool
     */
    public function has(string $key, string $locale): bool
    {
        return $this->get($key, $locale) !== null;
    }
}
