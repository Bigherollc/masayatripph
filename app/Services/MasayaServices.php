<?php

namespace App\Services;

use Akaunting\Money\Currency;
use Akaunting\Money\Money;
use App\Helpers\TranslateTextHelper;
use App\Models\Content;
use App\Models\Country;
use App\Models\Hotel;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Modules\Preference\Models\Currency as PreferenceCurrency;

class MasayaServices
{
    protected $client;

    protected $baseUrl;

    public function __construct()
    {
        $this->client = new Client([
            'verify' => false, // Disable SSL verification for local development
            'timeout' => 30,
        ]);
        $this->baseUrl = 'https://api.frankfurter.app/';
    }

    public function hotels()
    {
        try {
            // $client = new \GuzzleHttp\Client();
            // $response = $client->request('GET', config('app.url').'/api/public/hotel' ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'No Auth',
            //     ]
            // ]);
            // $hotels = json_decode($response->getBody()->getContents(),true);

            // return $hotels['hotels'];

            return Hotel::query()
                ->select(['id', 'hotelName', 'address'])
                ->orderBy('hotelName')
                ->get();
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function travelAgencies()
    {
        try {
            // $client = new \GuzzleHttp\Client();
            // $response = $client->request('GET', config('app.url').'/api/public/travelAgency' ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'No Auth',
            //     ]
            // ]);
            // $travelAgencies = json_decode($response->getBody()->getContents(),true);
            $travelAgencies['travelAgencies'] = [];

            return $travelAgencies['travelAgencies'];
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function countries()
    {
        try {
            // $client = new \GuzzleHttp\Client();
            // $response = $client->request('GET', config('app.url').'/api/public/country' ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'No Auth',
            //     ]
            // ]);
            // $response = json_decode($response->getBody()->getContents(),true);
            // return $response['countries'];

            return Country::all();
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function destinations()
    {
        try {
            $client = new \GuzzleHttp\Client;
            // $response = $client->request('GET', config('app.url').'/api/public/destinations' ,[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'No Auth',
            //     ]
            // ]);
            // $destinations = json_decode($response->getBody()->getContents(),true);
            $destinations = [
                ['country' => 'Philippines'],
            ];

            return $destinations;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function translate($string, $context = 'general')
    {
        // First try to find in messages translation file
        $translationKey = 'messages.' . strtolower(str_replace([' ', '-'], '_', $string));
        $translation = __($translationKey);

        // If found in translation file, use it
        if ($translation !== $translationKey) {
            return $translation;
        }

        // Otherwise, use auto-translation for dynamic content
        $locale = session('locale', app()->getLocale());
        if ($locale !== 'en' && !empty($string)) {
            return \App\Helpers\AutoTranslationHelper::translate($string, $locale, $context);
        }

        return $string;
    }

    public function translateHtml($html, $context = 'general')
    {
        if (empty($html)) {
            return $html;
        }

        $locale = session('locale', app()->getLocale());
        if ($locale === 'en') {
            return $html;
        }

        try {
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);

            // Handle UTF-8 encoding properly
            // We wrap in a partial structure to ensure encoding is respected without full html/body tags
            $html = mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8');

            // Load HTML with options to minimize structural changes
            $dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            $xpath = new \DOMXPath($dom);

            // Select all text nodes that are not inside script or style tags
            $nodes = $xpath->query('//text()[not(ancestor::script) and not(ancestor::style)]');

            if ($nodes) {
                foreach ($nodes as $node) {
                    $text = trim($node->nodeValue);
                    // Only translate substantial text
                    if (!empty($text) && strlen($text) > 1) {
                        // Translate the text content
                        $translated = $this->translate($text, $context);
                        $node->nodeValue = $translated;
                    }
                }
            }

            $result = $dom->saveHTML();
            libxml_clear_errors();

            return $result;
        } catch (\Exception $e) {
            Log::error('HTML Translation failed: ' . $e->getMessage());
            return $html;
        }
    }

    public function translateVue($string)
    {
        // First try to find in messages translation file
        $translationKey = 'messages.' . strtolower(str_replace([' ', '-'], '_', $string));
        $translation = __($translationKey);

        // If found in translation file, use it
        if ($translation !== $translationKey) {
            return $translation;
        }

        // Otherwise, use auto-translation for dynamic content
        $locale = session('locale', app()->getLocale());
        if ($locale !== 'en' && !empty($string)) {
            return \App\Helpers\AutoTranslationHelper::translate($string, $locale);
        }
        return $string;
    }

    public function translateNonVoid($string)
    {
        // First try to find in messages translation file
        $translationKey = 'messages.' . strtolower(str_replace([' ', '-'], '_', $string));
        $translation = __($translationKey);

        // If found in translation file, use it
        if ($translation !== $translationKey) {
            return $translation;
        }

        // Otherwise, use auto-translation for dynamic content
        $locale = session('locale', app()->getLocale());
        if ($locale !== 'en' && !empty($string)) {
            return \App\Helpers\AutoTranslationHelper::translate($string, $locale);
        }
        return $string;
    }

    public function translateContent($type, $id, $field, $defaultContent)
    {
        $locale = session('locale', app()->getLocale());

        if ($locale === 'en') {
            return $defaultContent;
        }

        // Find the content
        $content = Content::where('request_type', $type)
            ->where('request_id', $id)
            ->first();

        if (!$content) {
            return $defaultContent;
        }

        // Get translation
        $translation = $content->translation($locale);

        if ($translation && !empty($translation->$field)) {
            return $translation->$field;
        }

        return $defaultContent;
    }

    public function convert($amount)
    {
        $toCurrency = Session::get('currency') ? Session::get('currency') : 'PHP';
        $rate = 1;

        // Check if we have a cached rate for this session
        $cacheKey = 'currency_rate_' . $toCurrency;
        $cachedRate = Session::get($cacheKey);

        if ($toCurrency != 'PHP') {
            if ($cachedRate) {
                $rate = $cachedRate;
            } else {
                $response = $this->client->get($this->baseUrl . 'latest?base=PHP');
                $data = json_decode($response->getBody(), true);
                $rate = $data['rates'][$toCurrency] ?? 0;
                // dd($rate, $data, $response);
                if ($rate === 0) {
                    throw new \Exception('Currency conversion rate not found.');
                }

                // Cache the rate for this session (valid for 1 hour)
                Session::put($cacheKey, $rate);
            }
        } else {
            Session::put('currency', 'PHP');
        }

        $money =  new Money($amount * $rate, new Currency(Session::get('currency')), true);
        $symbol = $money->getCurrency()->getSymbol();

        Session::put('currency_sign', $symbol);

        return $money;
    }

    public function convertValue($amount)
    {
        $toCurrency = Session::get('currency') ? Session::get('currency') : 'PHP';
        $rate = 1;

        // Check if we have a cached rate for this session
        $cacheKey = 'currency_rate_' . $toCurrency;
        $cachedRate = Session::get($cacheKey);

        if ($toCurrency != 'PHP') {
            if ($cachedRate) {
                $rate = $cachedRate;
            } else {
                $response = $this->client->get($this->baseUrl . 'latest?base=PHP');
                $data = json_decode($response->getBody(), true);
                $rate = $data['rates'][$toCurrency] ?? 0;

                if ($rate === 0) {
                    throw new \Exception('Currency conversion rate not found.');
                }

                // Cache the rate for this session
                Session::put($cacheKey, $rate);
            }
        } else {
            Session::put('currency', 'PHP');
        }

        return ceil($amount * $rate);
    }

    public function convertToPHPValue($amount)
    {
        $toCurrency = Session::get('currency') ? Session::get('currency') : 'PHP';

        // If the session currency is PHP, no conversion needed
        if ($toCurrency == 'PHP') {
            return ceil($amount);
        }

        $rate = 1;

        // Check if we have a cached rate for this session
        $cacheKey = 'currency_rate_to_php_' . $toCurrency;
        $cachedRate = Session::get($cacheKey);

        if ($cachedRate) {
            $rate = $cachedRate;
        } else {
            $response = $this->client->get($this->baseUrl . 'latest?base=' . $toCurrency);
            $data = json_decode($response->getBody(), true);
            $rate = $data['rates']['PHP'] ?? 0;

            if ($rate === 0) {
                throw new \Exception('Currency conversion rate not found.');
            }

            // Cache the rate for this session
            Session::put($cacheKey, $rate);
        }

        return ceil($amount * $rate);
    }

    public function convertToUsd($currency, $amount)
    {
        try {
            $rate = 1;
            if ($currency != 'USD') {
                $response = $this->client->get($this->baseUrl . 'latest?base=' . $currency, [
                    'timeout' => 10, // 10 second timeout
                    'connect_timeout' => 5, // 5 second connection timeout
                ]);
                $data = json_decode($response->getBody(), true);
                $rate = $data['rates']['USD'] ?? 0;

                if ($rate === 0) {
                    throw new \Exception('Currency conversion rate not found.');
                }
            }

            $convertedValue = $amount * $rate;

            return floor($convertedValue);
        } catch (\Exception $e) {
            // Log the error but don't fail the entire operation
            \Log::warning('Currency conversion failed: ' . $e->getMessage() . ' for currency: ' . $currency);

            // Return a default conversion rate or the original amount
            // You can adjust this logic based on your business requirements
            if ($currency == 'PHP') {
                // Rough conversion: 1 USD = 50 PHP (adjust as needed)
                return floor($amount / 50);
            } elseif ($currency == 'EUR') {
                // Rough conversion: 1 USD = 0.85 EUR (adjust as needed)
                return floor($amount * 1.18);
            } else {
                // If we can't convert, just return the original amount
                return floor($amount);
            }
        }
    }

    public function convertToUsdValue($amount, $currency)
    {
        $currency_rate = 1;
        if ($currency === 'PHP') {
            return $amount * $currency_rate;
        }

        $currencyRate = PreferenceCurrency::where('code', $currency)->first();

        if (!$currencyRate) {
            return $amount * $currency_rate;
        }

        $usdRate = $this->convertToUsd($currency, $amount);
        $rate = $usdRate * $$currencyRate->convert_rate;


        return $rate;
    }
}
