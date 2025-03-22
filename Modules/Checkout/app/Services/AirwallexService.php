<?php

namespace Modules\Checkout\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class AirwallexService
{
    protected $client;
    protected $apiUrl;
    protected $clientId;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiUrl = 'https://api-demo.airwallex.com/api/v1';
        $this->clientId = "9mJ_-5BwRTW4J1C7oXWM_w"; // Store in .env
        $this->apiKey = "7c251ce27a3330963a7c63d9467348cf1013ab36551684d6bbefe75c800bb08d5d8f169f4e8e867cf8da861c197675e3"; // Store in .env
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

            return json_decode($response->getBody()->getContents(), true);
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
