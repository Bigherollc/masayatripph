<?php

namespace App\Services;

use Akaunting\Money\Currency;
use Akaunting\Money\Money;
use App\Helpers\TranslateTextHelper;
use App\Models\Country;
use App\Models\Hotel;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class MasayaServices
{
    protected $client;

    protected $baseUrl;

    public function __construct()
    {
        $this->client = new Client;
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

    public function translate($string)
    {
        // Set the source and target languages
        $targetLanguage = Session::get('language') ? Session::get('language') : 'en';
        TranslateTextHelper::setSource('en')->setTarget($targetLanguage);

        // Translate the text
        $translatedText = TranslateTextHelper::translate($string);

        // Output the translated text
        echo $translatedText;
    }

    public function translateVue($string)
    {
        // Set the source and target languages
        $targetLanguage = Session::get('language') ? Session::get('language') : 'en';
        TranslateTextHelper::setSource('en')->setTarget($targetLanguage);

        // Translate the text
        $translatedText = TranslateTextHelper::translate($string);

        // Output the translated text
        return $translatedText;
    }

    public function translateNonVoid($string)
    {
        // Set the source and target languages
        $targetLanguage = Session::get('language') ? Session::get('language') : 'en';
        TranslateTextHelper::setSource('en')->setTarget($targetLanguage);

        // Translate the text
        $translatedText = TranslateTextHelper::translate($string);

        // Output the translated text
        return $translatedText;
    }

    public function convert($amount)
    {
        $toCurrency = Session::get('currency') ? Session::get('currency') : 'PHP';
        $rate = 1;
        if ($toCurrency != 'PHP') {
            $response = $this->client->get($this->baseUrl.'latest?base=PHP');
            $data = json_decode($response->getBody(), true);
            $rate = $data['rates'][$toCurrency] ?? 0;

            if ($rate === 0) {
                throw new \Exception('Currency conversion rate not found.');
            }
        } else {
            Session::put('currency', 'PHP');
        }

        return new Money($amount * $rate, new Currency(Session::get('currency')), true);
    }

    public function convertValue($amount)
    {
        $toCurrency = Session::get('currency') ? Session::get('currency') : 'PHP';
        $rate = 1;
        if ($toCurrency != 'PHP') {
            $response = $this->client->get($this->baseUrl.'latest?base=PHP');
            $data = json_decode($response->getBody(), true);
            $rate = $data['rates'][$toCurrency] ?? 0;

            if ($rate === 0) {
                throw new \Exception('Currency conversion rate not found.');
            }
        } else {
            Session::put('currency', 'PHP');
        }

        return $amount * $rate;
    }

    public function convertToUsd($currency, $amount)
    {
        $rate = 1;
        if ($currency != 'USD') {
            $response = $this->client->get($this->baseUrl.'latest?base='.$currency);
            $data = json_decode($response->getBody(), true);
            $rate = $data['rates']['USD'] ?? 0;

            if ($rate === 0) {
                throw new \Exception('Currency conversion rate not found.');
            }
        }

        $convertedValue = $amount * $rate;

        return floor($convertedValue);
    }
}
