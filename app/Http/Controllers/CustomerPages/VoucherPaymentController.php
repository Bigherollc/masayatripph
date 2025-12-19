<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Services\OtpServices;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Str;

class VoucherPaymentController extends Controller
{
    public $otpService;

    public function __construct()
    {
        $this->otpService = new OtpServices;
    }

    /*
    |--------------------------------------------------------------------------
    | Voucher Payment
    | This controller is solely for voucher payment (tours, dining, visa, transportation)
    |--------------------------------------------------------------------------
    */
    public function payWithMaya(Request $request, $voucherCategory, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $transactionId = Crypt::decryptString($id);
            $paymentReferenceNo = Str::random(20);
            $amountPaid = Crypt::decryptString($request->input('amountPaid'));

            $rrn = $client->request('POST', env('API_URL') . '/customer/saveReferenceNo/' . $transactionId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentReferenceNo' => $paymentReferenceNo,
                ],
            ]);

            if ($voucherCategory == 'tours') {
                $transaction = new TourController;
                $transaction = $transaction->getTransactionItems($id, $amountPaid, $paymentReferenceNo);
            } elseif ($voucherCategory == 'transportation') {
                $transaction = new TransportationController;
                $transaction = $transaction->getTransactionItems($id, $amountPaid, $paymentReferenceNo);
            }

            $transaction['currency'] = 'PHP'; // change to stored currency

            // Paymaya
            $response = $client->request('POST', env('API_URL') . '/paymaya/pay', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transaction' => $transaction,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect($response['redirectUrl']);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function payWithMayaSuccess($voucherCategory, $paymentReferenceNo, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('POST', env('API_URL') . '/paymaya/success/' . $paymentReferenceNo, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $paymaya = json_decode($response->getBody()->getContents(), true);

            if ($voucherCategory == 'tours') {
                $transaction = new TourController;
                $paymentRequest = [
                    'paymentMethod' => $paymaya[0]['fundSource']['details']['scheme'],
                    'amount' => $paymaya[0]['amount'],
                    'paymentReferenceNo' => $paymentReferenceNo,
                    'transactionId' => $id,
                    'currency' => $paymaya[0]['currency'],
                ];
                $transaction = $transaction->paymentSuccess($paymentRequest);
            } elseif ($voucherCategory == 'transportation') {
                $transaction = new TransportationController;
                $paymentRequest = [
                    'paymentMethod' => $paymaya[0]['fundSource']['details']['scheme'],
                    'amount' => $paymaya[0]['amount'],
                    'paymentReferenceNo' => $paymentReferenceNo,
                    'transactionId' => $id,
                    'currency' => $paymaya[0]['currency'],
                ];
                $transaction = $transaction->processPaymentSuccess($paymentRequest);
            }

            return $transaction;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function sendOtpMasayaPoints($voucherCategory, $transactionId)
    {
        try {
            $emailBody = [
                'subject' => 'Pay with Masaya Points - OTP',
                'body' => 'To purchase with masaya points, please use the following one-time PIN:',
            ];
            $this->otpService->generateOTP(Auth::id(), $emailBody);

            return redirect('/voucherPayment/' . $voucherCategory . '/otp/' . $transactionId);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function paymentOtp(Request $request, $voucherCategory, $transactionId)
    {
        try {
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            return view('customer.voucherPayment.otp', [
                'pageType' => 'withHeader',
                'transactionId' => $transactionId,
                'voucherCategory' => $voucherCategory,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function paymentOtpLogin(Request $request, $voucherCategory, $id)
    {
        try {
            $userId = Auth::id();
            $otpLogin = $this->otpService->otpLogin($request->input('otp'), $userId);
            if ($otpLogin == 'OK') {
                return redirect('/voucherPayment/' . $voucherCategory . '/confirm/' . $id);
            } else {
                return redirect()->back()->withInput()->with([
                    'otpMessage' => $otpLogin,
                    'pageType' => 'withHeader',
                ]);
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmMasayaPointsPayment($voucherCategory, $transactionId)
    {
        try {
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($transactionId);
            $response = $client->request('GET', env('API_URL') . '/transaction/get/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $voucherCategory,
                ],
            ]);
            $transaction = json_decode($response->getBody()->getContents(), true);

            if ($voucherCategory == 'tours') {
                $voucher = $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package'];
            } elseif ($voucherCategory == 'transportation') {
                $voucher = $transaction['transaction']['transaction_deal'][0]['transaction_transportation_details'][0]['transportation'];
            }

            $response = $client->request('GET', env('API_URL') . '/public/voucherUserReview/active/' . $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package']['voucherId'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);

            $reviews = json_decode($response->getBody()->getContents(), true);
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . Auth::id(), [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $profile = json_decode($response->getBody()->getContents(), true);

            return view('customer.voucherPayment.masayaPoints', [
                'transaction' => $transaction['transaction'],
                'voucher' => $voucher,
                'pageType' => 'withHeader',
                'memberDetails' => $profile['profile'],
                'voucherCategory' => $voucherCategory,
                'transactionId' => $transactionId,
                'reviews' => $reviews['reviews'],
                'voucherReviews' => $reviews['voucherReviews'],
                'noOfReviews' => count($reviews['voucherReviews']),
                'service' => ($reviews['reviews'][0]['service'] / 5) * 100,
                'facility' => ($reviews['reviews'][0]['facility'] / 5) * 100,
                'valueForMoney' => ($reviews['reviews'][0]['valueForMoney'] / 5) * 100,
                'safetyMeasures' => ($reviews['reviews'][0]['safetyMeasures'] / 5) * 100,
                'average' => $reviews['average'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function savePayment(Request $request, $voucherCategory, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $masayaPoints = Crypt::decryptString($request->input('masayaPoints'));
            $response = $client->request('PUT', env('MASAYA_POINT_API_URL') . '/member/deduct/' . Auth::id(), [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'masayaPoints' => $masayaPoints,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            if ($voucherCategory == 'tours') {
                $payment = new TourController;
                $paymentRequest = [
                    'paymentMethod' => 'Masaya Points',
                    'amount' => $masayaPoints,
                    'paymentReferenceNo' => Str::random(20),
                    'currency' => 'MP',
                    'transactionId' => $id,
                ];
                $payment = $payment->paymentSuccess($paymentRequest);
            } elseif ($voucherCategory == 'transportation') {
                $payment = new TransportationController;
                $paymentRequest = [
                    'paymentMethod' => 'Masaya Points',
                    'amount' => $masayaPoints,
                    'paymentReferenceNo' => Str::random(20),
                    'currency' => 'MP',
                    'transactionId' => $id,
                ];
                $payment = $payment->processPaymentSuccess($paymentRequest);
            }

            return $payment;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function payWithEpicPoints($voucherCategory, $tid)
    {
        try {
            return view('customer.voucherPayment.epicPoints', [
                'tid' => $tid,
                'voucherCategory' => $voucherCategory,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicPoints(Request $request, $voucherCategory, $tid)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($tid);
            $response = $client->request('GET', env('API_URL') . '/transaction/get/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $voucherCategory,
                ],
            ]);
            $transaction = json_decode($response->getBody()->getContents(), true);

            // Epic Points
            $response = $client->request('POST', env('API_URL') . '/epicPoints/sendOtp', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'memberId' => $request->input('memberId'),
                    'pin' => $request->input('pin'),
                    'price' => $transaction['transaction']['totalPrice'],
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if ($data['exitCode'] == 0) {
                return redirect()->back()->withInput()->with([
                    'response' => [
                        'message' => 'Epic Error',
                        'errors' => ['error' => [$data['response']['error']]],
                    ]
                ]);
            } else {

                return redirect('/voucherPayment/' . $voucherCategory . '/epicPoints/otp/' . $tid . '?refId=' . $data['response']['refId'] . '&digits=' . $data['response']['last4Digits'] . '&memId=' . Crypt::encryptString($request->input('memberId')));
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function epicPointsOtp(Request $request, $voucherCategory, $tid)
    {
        try {
            $data = [
                'refId' => $request->get('refId'),
                'digits' => $request->get('digits'),
                'memId' => $request->get('memId'), // encrypted
            ];

            return view('customer.voucherPayment.epicOtp', [
                'data' => $data,
                'tid' => $tid,
                'voucherCategory' => $voucherCategory,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicOtp(Request $request, $voucherCategory, $tid)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($tid);
            $paymentReferenceNo = Str::random(20);

            $response = $client->request('GET', env('API_URL') . '/transaction/get/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $voucherCategory,
                ],
            ]);
            $transaction = json_decode($response->getBody()->getContents(), true);

            // Epic Points
            $response = $client->request('POST', env('API_URL') . '/epicPoints/verify', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'memberId' => Crypt::decryptString($request->input('memberId')),
                    'otp' => $request->input('otp'),
                    'price' => $transaction['transaction']['totalPrice'],
                    'paymentReferenceNo' => $paymentReferenceNo,
                    'refId' => $request->input('refId'),
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if ($data['exitCode'] == 0) {
                return redirect()->back()->withInput()->with([
                    'response' => [
                        'message' => 'Epic Error',
                        'errors' => ['error' => [$data['response']['error']]],
                    ]
                ]);
            } else {
                if ($voucherCategory == 'tours') {
                    $payment = new TourController;
                    $paymentRequest = [
                        'paymentMethod' => 'Epic Points',
                        'amount' => $transaction['transaction']['totalPrice'],
                        'paymentReferenceNo' => $paymentReferenceNo,
                        'transactionId' => $tid,
                        'currency' => 'EP',
                    ];
                    $payment = $payment->paymentSuccess($paymentRequest);
                } elseif ($voucherCategory == 'transportation') {
                    $payment = new TransportationController;
                    $paymentRequest = [
                        'paymentMethod' => 'Epic Points',
                        'amount' => $transaction['transaction']['totalPrice'],
                        'paymentReferenceNo' => $paymentReferenceNo,
                        'transactionId' => $tid,
                        'currency' => 'EP',
                    ];
                    $payment = $payment->processPaymentSuccess($paymentRequest);
                }

                return $payment;
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
