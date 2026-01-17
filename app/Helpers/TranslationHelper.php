<?php

if (!function_exists('trans_db')) {
    /**
     * Translate the given message checking database first, then falling back to file
     *
     * @param string|null $key
     * @param array $replace
     * @param string|null $locale
     * @return string|array
     */
    function trans_db(?string $key = null, array $replace = [], ?string $locale = null): string|array
    {
        if (is_null($key)) {
            return '';
        }

        $locale = $locale ?? app()->getLocale();

        // Try to get from database first
        $dbLoader = app('translation.loader.database');
        $translation = $dbLoader->get($key, $locale, $replace);

        // If found in database, return it
        if ($translation !== null) {
            return $translation;
        }

        // Fall back to Laravel's standard translation
        return __($key, $replace, $locale);
    }
}

if (!function_exists('get_active_languages')) {
    /**
     * Get all active languages from database
     *
     * @return array
     */
    function get_active_languages(): array
    {
        $dbLoader = app('translation.loader.database');
        return $dbLoader->getActiveLanguages();
    }
}

if (!function_exists('clear_translation_cache')) {
    /**
     * Clear translation cache
     *
     * @param string|null $locale
     * @return void
     */
    function clear_translation_cache(?string $locale = null): void
    {
        $dbLoader = app('translation.loader.database');
        $dbLoader->clearCache($locale);
    }
}
