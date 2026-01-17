<?php

namespace App\Helpers;

use Illuminate\Support\Facades\App;
use Modules\Preference\Models\Language;

class TranslateTextHelper
{
    /**
     * @var string Default source language.
     */
    private static string $source = 'en';

    /**
     * @var string Default target language.
     */
    private static string $target = 'ar';

    /**
     * Set the source language.
     *
     * @param string $source The source language code.
     * @return self This instance of the class.
     */
    public static function setSource(string $source): self
    {
        self::$source = $source;

        return new self;
    }

    /**
     * Set the target language.
     *
     * @param string $target The target language code.
     * @return self This instance of the class.
     */
    public static function setTarget(string $target): self
    {
        self::$target = $target;

        return new self;
    }

    /**
     * Translate the given text using database first, then Laravel's built-in translation system.
     *
     * @param string $text The text to be translated.
     * @return string The translated text.
     */
    public static function translate(string $text): string
    {
        // Use database translation first if available
        return trans_db($text);
    }

    /**
     * Get available active languages from the Language model
     *
     * @return array
     */
    public static function getLanguages()
    {
        return get_active_languages();
    }
}
