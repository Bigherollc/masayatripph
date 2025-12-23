<?php

namespace Modules\Checkout\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\PaymentGateway\Models\PaymentMethodCredentials;

class AirwallexService
{
    protected $client;
    protected $apiUrl;
    protected $clientId;
    protected $apiKey;

    public function __construct()
    {
        $paymentMethod = PaymentMethod::where('method', 'Airwallex')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $paymentMethod->id)->latest()->first();
        $credentials = json_decode($pmc->credentials);
        $this->client = new Client();
        $this->apiUrl = config('airwallex.api');
        $this->clientId = $credentials->AIRWALLEX_CLIENT_ID ?? ''; // Store in .env
        $this->apiKey = $credentials->AIRWALLEX_CLIENT_SECRET ?? ''; // Store in .env
    }

    /**
     * Authenticate with Airwallex to get Bearer Token
     */
    public function authenticate()
    {
        try {
            $response = $this->client->post($this->apiUrl . '/authentication/login', [
                'headers' => [
                    'x-client-id' => $this->clientId,
                    'x-api-key' => $this->apiKey,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            dd($data);
            return $data['token'] ?? null;
        } catch (RequestException $e) {
            // Log the error if needed
            dd($e);
            \Log::error('Airwallex Auth Failed: ' . $e->getMessage());
            return null;
        }
    }


    /**
     * Create Payment Intent using the Airwallex API
     */
    public function createPaymentIntent($amount, $currency, $merchantOrderId, $requestId,$returnUrl)
    {
        $token = $this->authenticate();
        if (!is_string($token) || empty($token)) {
            return ['error' => true, 'message' => 'Authentication failed'];
        }
        try {
            $response = $this->client->post($this->apiUrl . '/pa/payment_intents/create', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'amount' => $amount,
                    'currency' => $currency,
                    'merchant_order_id' => $merchantOrderId,
                    'request_id' => now()->timestamp,
                    'return_url' => url($returnUrl),
                ],
            ]);


            $mode = config('airwallex.mode');

            $data = json_decode($response->getBody()->getContents(), true);

            $data['mode'] = $mode;

            return $data;
        } catch (RequestException $e) {
            return [
                'error' => true,
                'message' => $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage(),
            ];
        }
    }
    public function updatePaymentIntent($id,$amount, $metadata,$returnUrl = null)
    {
        $token = $this->authenticate();
        if (!$token) {
            return ['error' => true, 'message' => 'Authentication failed'];
        }

        try {
            $response = $this->client->post($this->apiUrl . '/pa/payment_intents/'.$id.'/update', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'id' => $id,
                    'amount' => $amount,
                    'metadata' => $metadata,
                    'request_id' => now()->timestamp,
                    'return_url' => url($returnUrl),
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            return [
                'error' => true,
                'message' => $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage(),
            ];
        }
    }
    public function retrievePaymentIntent($id)
    {
        $token = $this->authenticate();
        if (!$token) {
            return ['error' => true, 'message' => 'Authentication failed'];
        }

        try {
            $response = $this->client->get($this->apiUrl . '/pa/payment_intents/'.$id, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            return [
                'error' => true,
                'message' => $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage(),
            ];
        }
    }
}
