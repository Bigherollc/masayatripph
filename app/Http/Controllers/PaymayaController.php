<?php

namespace App\Http\Controllers;

use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Wsjmnh\Alipay;

class PaymayaController extends Controller
{
    public function pay(Request $request)
    {
        try
        {
            $appId = env('ALIPAY_APP_ID');
            $privateKey = env('ALIPAY_PRIVATE_KEY');
            $publicKey = env('ALIPAY_PUBLIC_KEY');
            $notifyUrl = env('ALIPAY_NOTIFY_URL');
            $gatewayUrl = 'https://openapi.alipay.com/gateway.do'; // for sandbox url

            $orderId = $request->post('orderId');
            $amount = $request->post('amount');

            if (empty($orderId) || empty($amount)) {
                return response()->json(['error' => 'Invalid order or amount', 400]);
            }

            $aop = new AopClient();
            $aop->gatewayUrl = $gatewayUrl;
            $aop->appId = $appId;
            $aop->rsaPrivateKey = $privateKey;
            $aop->format = 'json';
            $aop->signType = 'RSA2';

            $request = new AlipayTradePayRequest();
            $request->setReturnUrl($returnUrl);
            $request->setNotifyUrl($notifyUrl);

            $bizContent = [
                'out_trade_no' = $orderId,
                'product_code' => 'FAST_INSTANT_TRADE_PAY',
                'total_amount' => $amount,
                'subject' => 'Order payment',
            ];
            $request->setBizContent(json_encode($bizContent));

            // $client = new \GuzzleHttp\Client();
            // $response = $client->request('POST', 'https://pg-sandbox.paymaya.com/checkout/v1/checkouts', [
            // 'headers' => [
            //     'accept' => 'application/json',
            //     'authorization' => 'Basic '.base64_encode(env('MAYA_PK')),
            //     'content-type' => 'application/json',
            // ],
            // 'body' => '{
            //             "totalAmount":{"value":'.$request->post('transaction')['amountPaid'].',"currency":"'.$request->post('transaction')['currency'].'"},
            //             "buyer":{
            //                 "contact":{"phone":"'.Auth::user()->mobileNo.'", "email":"'.Auth::user()->email.'"},
            //                 "firstName":"'.Auth::user()->firstName.'",
            //                 "lastName":"'.Auth::user()->lastName.'"
            //             },
            //             "redirectUrl":{
            //                 "success":"'.$request->post('transaction')['successRedirectUrl'].'",
            //                 "failure":"'.$request->post('transaction')['failureRedirectUrl'].'"
            //             },
            //             "requestReferenceNumber":"'.$request->post('transaction')['paymentReferenceNo'].'",
            //             "items": '.json_encode($request->post('transaction')['items']).'
            //         }',
            // ]);
            $response = $aop->pageExecute($request, 'GET');
            // $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->away($response);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    
    public function success($paymentReferenceNo)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://pg-sandbox.paymaya.com/payments/v1/payment-rrns/'.$paymentReferenceNo, [
                'headers' => [
                    'authorization' => 'Basic '.base64_encode(env('MAYA_SK')),
                    'accept' => 'application/json',
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(),true);
            return $response;


        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }
}
