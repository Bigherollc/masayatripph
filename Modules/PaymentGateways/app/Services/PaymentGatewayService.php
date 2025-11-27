<?php

namespace Modules\PaymentGateways\Services;

use Modules\PaymentGateways\Models\PaymentGateway;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Checkout\Session;
use Yansongda\Pay\Pay;
use Illuminate\Support\Facades\Session as LaravelSession;

class PaymentGatewayService
{   
    // Get Stripe credentials from the database
    public function getStripeCredentials()
    {
        $gateway = PaymentGateway::where('gateway', 'stripe')->first();
        return $gateway ? json_decode($gateway->credentials) : null;
    }

    // Get Alipay credentials from the database
    public function getAlipayCredentials()
    {
        $gateway = PaymentGateway::where('gateway', 'alipay')->first();
        return $gateway ? json_decode($gateway->credentials) : null;
    }

    // Stripe payment method
    public function stripePayment($amount)
    {
        $credentials = $this->getStripeCredentials();
        if (!$credentials) {
            return response()->json(['error' => 'Stripe credentials not found'], 404);
        }

        Stripe::setApiKey($credentials->secret_key);

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount * 100, // Amount in cents
            'currency' => LaravelSession::get('currency') ? LaravelSession::get('currency') : 'PHP'
        ]);

        return $paymentIntent->client_secret;
    }

    // Stripe checkout session method
    public function striperCheckoutSession($data)
    {   
        $credentials = $this->getStripeCredentials();
        if (!$credentials) {
            return response()->json(['error' => 'Stripe credentials not found'], 404);
        }

        Stripe::setApiKey($credentials->secret_key);

        $session = Session::create($data);

        return $session->id;
    }

    // Alipay payment method
    public function alipayPayment($orderData)
    {
        $credentials = $this->getAlipayCredentials();
        if (!$credentials) {
            return response()->json(['error' => 'Alipay credentials not found'], 404);
        }

        $order = [
            'out_trade_no' => time(),
            'total_amount' => $orderData['amount'],
            'subject' => $orderData['subject'],
        ];

        $payment = Pay::alipay()->web($order);
        return $payment->getContent();
    }
}
