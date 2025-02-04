<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Preference\Models\Language;
use Modules\Preference\Models\Translation;
use Stichoza\GoogleTranslate\Exceptions\LargeTextException;
use Stichoza\GoogleTranslate\Exceptions\RateLimitException;
use Stichoza\GoogleTranslate\Exceptions\TranslationRequestException;
use Stichoza\GoogleTranslate\GoogleTranslate;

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
     * Translate the given text from the source language to the target language.
     *
     * @param string $text The text to be translated.
     * @return string The translated text.
     */
    public static function translate(string $text): string
    {
        $locale = session()->get('locale') ?? 'en';


        $cacheKey = "translation_{$locale}_" . md5($text);


        $translate = Translation::where('from', 'like', '%' . $text . '%')
            ->where('locale', $locale)
            ->select(['to'])
            ->first();

        return $translate ? $translate->to : $text;

    }

    public static function getLanguages()
    {
        return collect(Language::all())->toArray();
    }


}
