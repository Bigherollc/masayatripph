<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Http\Requests\EpicPointRequest;
use App\Services\MasayaServices;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MasayaPointController extends Controller
{
    public $epicPointValue = 1.25;
    public function index(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->id;

            $response = $client->request('GET', env('MASAYA_POINT_API_URL') . '/masayaPoint' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $masayaPoint = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/profile/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $profile = json_decode($response->getBody()->getContents(),true);
            return view('customer.masayaPoints.index', [
                'value' => $masayaPoint['current'],
                'masayaPoints' => $profile['profile']['masaya_points'],
                'tid' => !empty($request->input('tid')) ? $request->input('tid') : 0,
                'type' => !empty($request->input('type')) ? $request->input('type') : 0,
                'epicPointValue' => $this->epicPointValue
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($value, Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('MASAYA_POINT_API_URL') . '/masayaPoint' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $masayaPoint = json_decode($response->getBody()->getContents(),true);

            if($value < 4000)
            {
                $masayaPoints = $value;
            }
            else if($value >= 4000 && $value <= 10000)
            {
                $masayaPoints = $value + ($value * 15/100);
            }
            else if($value > 10000)
            {
                $masayaPoints = $value + ($value * 25/100);
            }

            return view('customer.masayaPoints.checkout', [
                'value' => $value,
                'totalMasayaPoints' => $masayaPoints,
                'masayaPoint' => $masayaPoint['current'],
                'tid' => $request->input('tid'),
                'type' => $request->input('type'),
                'mop' => $request->input('mop'),
                'epicPointValue' => $this->epicPointValue
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function convertTotal($value)
    {
        try
        {
            $masayaService = new MasayaServices();
            return $masayaService->convert($value);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payWithMaya(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('MASAYA_POINT_API_URL') . '/masayaPoint' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $masayaPoint = json_decode($response->getBody()->getContents(),true);

            $points = $request->input('masayaPoints');
            $amountPaid = $masayaPoint['current'] * $points;
            $currency = 'PHP';
            $paymentReferenceNo = Str::random(20);
            $item = [
                [
                    'amount' => ['value' => $masayaPoint['current'], 'description' => 'per masaya point'],
                    'totalAmount' => ['value' => $amountPaid],
                    'name' => 'Purchase Masaya Points',
                    'code' => 'MP',
                    'description' => 'Purchase Masaya Points',
                    'quantity' => 2000
                ]
            ];
          
            $transactionDetails = [
                'successRedirectUrl' => env('APP_URL')."/masayaPoints/payment/paymaya/success/?refNo=".$paymentReferenceNo."&quantity=".$points."&unit=".$masayaPoint['current']."&tid=".$request->input('tid').'&type='.$request->input('type'),
                'failureRedirectUrl' => env('APP_URL')."/masayaPoints/checkout/".$points."?tid=".$request->input('tid').'&type='.$request->input('type'),
                'items' => $item,
                'transaction' => [],
                'amountPaid' => $amountPaid,
                'paymentReferenceNo' => $paymentReferenceNo,
                'currency' => $currency
            ];

            // Paymaya
            $response = $client->request('POST', env('API_URL') . '/paymaya/pay',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transaction' => $transactionDetails,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect($response['redirectUrl']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payWithMayaSuccess(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('POST', env('API_URL') . '/paymaya/success/' . $request->input('refNo'),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $paymaya = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('POST', env('MASAYA_POINT_API_URL') . '/transaction' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json'=> [
                    'userId' => Auth::id(),
                    'paymentReferenceNo' => $request->input('refNo'),
                    'masayaPoints' =>  $request->input('quantity'),
                    'unitPrice' => $request->input('unit'),
                    'totalPrice' => $paymaya[0]['amount'],
                    'paymentStatus' => 1,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            $pointExpiration = $client->request('PUT', env('MASAYA_POINT_API_URL') . '/member/pointsExpiration/' . Auth::id() ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            if($request->input('tid') == 0){
                return redirect('/profile#containerMasayaPoints');
            }
            else if($request->input('type') == 'hotel'){
                return redirect('/payment/'.$request->input('tid'));
            }
            else if($request->input('type') == 'tour'){
                return redirect('/tourPayment/'.$request->input('tid'));
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payWithEpicPoints(Request $request, $tid)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $unit = $this->epicPointValue;
            $totalPrice = $request->input('masayaPoints') * $unit;

            $response = $client->request('POST', env('MASAYA_POINT_API_URL') . '/transaction/unpaid' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json'=> [
                    'userId' => Auth::id(),
                    'masayaPoints' =>  $request->input('masayaPoints'), //will be converted in api 
                    'unitPrice' => $unit,
                    'totalPrice' => $totalPrice,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            return view('customer.masayaPoints.epicPoints', [
                'tid' => $tid,
                'masayaPoints' => $request->input('masayaPoints'),
                'transaction' => $response['transaction'],
                'type' => $request->input('type')
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicPoints(Request $request, $tid, $mtid)
    {
        try {
            $validator = Validator::make($request->all(), [
                'memberId' => 'required|numeric',
                'pin' => 'required|numeric',
            ]);
            if($validator->fails())
            {
                $response = ['errors' => array($validator->messages()->all()), 'message' => 'Epic Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($mtid);

            $response = $client->request('GET', env('MASAYA_POINT_API_URL') . '/transaction/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $transaction = json_decode($response->getBody()->getContents(),true);

            // Epic Points
            $response = $client->request('POST', env('API_URL') . '/epicPoints/sendOtp',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json'=> [
                    'memberId' => $request->input('memberId'),
                    'pin' => $request->input('pin'),
                    'price' => $transaction['transaction']['totalPrice']
                ]
            ]);
            
            $data = json_decode($response->getBody()->getContents(),true);
            
            if ($data['exitCode'] == 0)
            {
                return redirect()->back()->withInput()->with([
                        'response' => 
                                    [
                                    'message' => 'Epic Error', 
                                    'errors'  => ['error' => [$data['response']['error']]]
                                    ]]);
            }
            else {

               return redirect('/masayaPoints/payment/epicPoints/otp/'.$tid.'/'.$mtid.'?refId='.$data['response']['refId'].'&digits='.$data['response']['last4Digits'].'&memId='.Crypt::encryptString($request->input('memberId')).'&type='.$request->input('type'));
            }

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function epicPointOtp(Request $request, $tid, $mtid)
    {
        try {
            $data = [
                'refId' => $request->input('refId'),
                'digits' => $request->input('digits'),
                'memId' => $request->input('memId'), // encrypted
            ];

            return view('customer.masayaPoints.epicOtp', [
                'data' => $data,
                'tid' => $tid,
                'mtid' => $mtid,
                'type' => $request->input('type')
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicOtp(Request $request, $tid, $mtid)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($mtid);
            $paymentReferenceNo = Str::random(20);

            $response = $client->request('GET', env('MASAYA_POINT_API_URL') . '/transaction/' . $id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $transaction = json_decode($response->getBody()->getContents(),true);

            // Epic Points
            $response = $client->request('POST', env('API_URL') . '/epicPoints/verify',[
            'headers' => [
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ],
            'json'=> [
                'memberId' => Crypt::decryptString($request->input('memberId')),
                'otp' => $request->input('otp'),
                'price' => $transaction['transaction']['totalPrice'],
                'paymentReferenceNo' => $paymentReferenceNo,
                'refId' => $request->input('refId')
            ]
            ]);
            
            $data = json_decode($response->getBody()->getContents(),true);

            if ($data['exitCode'] == 0)
            {
                return redirect()->back()->withInput()->with([
                    'response' => [
                                'message' => 'Epic Error', 
                                'errors'  => ['error' => [$data['response']['error']]]
                                ]]);
            }
            else {

                $response = $client->request('PUT', env('MASAYA_POINT_API_URL') . '/transaction/pay/' . $id ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json'=> [
                        'paymentReferenceNo' => $paymentReferenceNo,
                    ]
                ]);
                $response = json_decode($response->getBody()->getContents(),true);
    
                $pointExpiration = $client->request('PUT', env('MASAYA_POINT_API_URL') . '/member/pointsExpiration/' . Auth::id() ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);
    
                if($request->input('tid') == 0 && $request->input('type') == 0){
                    return redirect('/profile#containerMasayaPoints');
                }
                else if($request->input('type') == 'hotel'){
                    return redirect('/payment/'.$request->input('tid'));
                }
                else if($request->input('type') == 'tour'){
                    return redirect('/tourPayment/'.$request->input('tid'));
                }
            }

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
