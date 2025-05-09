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
        $this->apiUrl = 'https://api-demo.airwallex.com/api/v1';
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
            return $data['token'] ?? null;
        } catch (RequestException $e) {
            return [
                'error' => true,
                'message' => $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage(),
            ];
        }
    }

    /**
     * Create Payment Intent using the Airwallex API
     */
    public function createPaymentIntent($amount, $currency, $merchantOrderId, $requestId,$returnUrl)
    {
        $token = $this->authenticate();
        if (!$token) {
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

            return [];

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
