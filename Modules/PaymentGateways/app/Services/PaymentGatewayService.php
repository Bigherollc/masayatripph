<?php

namespace Modules\PaymentGateways\Services;

use Illuminate\Support\Facades\Session;
use Modules\PaymentGateways\Models\PaymentGateway;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Yansongda\Pay\Pay;

class PaymentGatewayService
{
    // Get Stripe credentials from the database
    public function getStripeCredentials()
    {
        $gateway = PaymentGateway::where('gateway', 'stripe')->first();

        return $gateway ? $gateway->credentials : null;
    }

    // Get Alipay credentials from the database
    public function getAlipayCredentials()
    {
        $gateway = PaymentGateway::where('gateway', 'alipay')->first();

        return $gateway ? $gateway->credentials : null;
    }

    // Stripe payment method
    public function stripePayment($amount)
    {
        $credentials = $this->getStripeCredentials();
        if (! $credentials) {
            return response()->json(['error' => 'Stripe credentials not found'], 404);
        }

        Stripe::setApiKey($credentials['secret_key']);

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount * 100, // Amount in cents
            'currency' => Session::get('currency') ? Session::get('currency') : 'PHP',
        ]);

        return $paymentIntent->client_secret;
    }

    // Alipay payment method
    public function alipayPayment($orderData)
    {
        $credentials = $this->getAlipayCredentials();
        if (! $credentials) {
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
