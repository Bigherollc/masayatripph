<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function getBalance(Request $request)
    {
        try {
           
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://api.xendit.co/balance?account_type=CASH',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeCustomer(Request $request)
    {
        try {
           
            $referenceId = Str::random(20);
            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.xendit.co/customers',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
                'json' => [
                    'reference_id' => $referenceId,
                    'type' => 'INDIVIDUAL',
                    'individual_detail' => [
                        'given_names' => $request->post('firstName'),
                        'surname' => $request->post('lastName'),
                    ], 
                    'email' => $request->post('email'),
                    'mobile_number' => $request->post('mobileNo')
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function eWallet(Request $request)
    {
        try {
           
            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.xendit.co/payment_requests',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
                'json' => [
                    'amount' => 1,
                    'currency' => 'PHP',
                    'country' => 'PH', 
                    'customer_id' => $request->post('customerId'),
                    'payment_method' => [
                        'type' => 'EWALLET',
                        'reusability' => 'ONE_TIME_USE',
                        'ewallet' => [
                            'channel_code' => 'GCASH',
                            'channel_properties' => [
                                'success_return_url' => 'http://'.$request->post('hotel').'.localhost:8081/cart',
                                'failure_return_url' => 'http://'.$request->post('hotel').'.localhost:8081/cart',
                            ],
                        ],
                    ],
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function redeemEWallet(Request $request)
    {
        try {
           
            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.xendit.co/payment_requests',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
                'json' => [
                    'amount' => 1,
                    'currency' => 'PHP',
                    'payment_method_id' => $request->post('paymentMethodId'),
                    'description' => 'This is a description',
                    'channel_properties' => [
                        'success_return_url' => 'http://localhost:8082/api/payment/success',
                        'redeem_points' => 'REDEEM_ALL',
                    ],
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeInvoice(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.xendit.co/v2/invoices',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
                'json' => [
                    'external_id' => $request->post('referenceNo'),
                    'amount' => $request->post('amount'),
                    'description' => 'Voucher Purchase',
                    'invoice_duration' => 86400,
                    'customer' => [
                        'mobile_number' => $request->post('mobileNo'),
                    ],
                    'customer_notification_preference' => [
                        'invoice_created' => [
                            'sms',
                        ],
                        'invoice_reminder' => [
                            'sms',
                        ],
                        'invoice_paid' => [
                            'sms',
                        ],
                        'invoice_expired' => [
                            'sms',
                        ]
                    ],
                    'items' => $request->post('items'),
                    'success_redirect_url' => $request->post('successCallbackUrl'),
                    'failure_redirect_url' => $request->post('failCallbackUrl'),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function mockStoreInvoice(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('POST', 'https://api.xendit.co/v2/invoices',[
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
                ],
                'json' => [
                    'external_id' => 'inv-'.Str::random(20),
                    'amount' => '60000',
                    'description' => 'Voucher Purchase',
                    'invoice_duration' => 86400,
                    'customer' => [
                        'mobile_number' => '09123456789',
                    ],
                    // 'customer_notification_preference' => [
                    //     'invoice_created' => [
                    //         'sms',
                    //     ],
                    //     'invoice_reminder' => [
                    //         'sms',
                    //     ],
                    //     'invoice_paid' => [
                    //         'sms',
                    //     ],
                    //     'invoice_expired' => [
                    //         'sms',
                    //     ]
                    // ],
                    // // 'items' => $request->post('items'),
                    'success_redirect_url' => 'http://starhotel.localhost:8000/template-account',
                    'failure_redirect_url' => 'http://starhotel.localhost:8000/template-cart',
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);

            return $response;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
