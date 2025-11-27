<?php

namespace App\Http\Controllers;

use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymayaController extends Controller
{
    public function pay(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $response = $client->request('POST', 'https://pg-sandbox.paymaya.com/checkout/v1/checkouts', [
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => 'Basic '.base64_encode(env('MAYA_PK')),
                    'content-type' => 'application/json',
                ],
                'body' => '{
                        "totalAmount":{"value":'.$request->input('transaction')['amountPaid'].',"currency":"'.$request->input('transaction')['currency'].'"},
                        "buyer":{
                            "contact":{"phone":"'.Auth::user()->mobileNo.'", "email":"'.Auth::user()->email.'"},
                            "firstName":"'.Auth::user()->firstName.'",
                            "lastName":"'.Auth::user()->lastName.'"
                        },
                        "redirectUrl":{
                            "success":"'.$request->input('transaction')['successRedirectUrl'].'",
                            "failure":"'.$request->input('transaction')['failureRedirectUrl'].'"
                        },
                        "requestReferenceNumber":"'.$request->input('transaction')['paymentReferenceNo'].'",
                        "items": '.json_encode($request->input('transaction')['items']).'
                    }',
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function success($paymentReferenceNo)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $response = $client->request('GET', 'https://pg-sandbox.paymaya.com/payments/v1/payment-rrns/'.$paymentReferenceNo, [
                'headers' => [
                    'authorization' => 'Basic '.base64_encode(env('MAYA_SK')),
                    'accept' => 'application/json',
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
