<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PhoenixController;
use App\Models\TransactionStatus;
use App\Services\OtpServices;
use Auth;
use Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function checkOut(Request $request, $id=null)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/room/reviews/' . $transaction['roomTypeId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);

            return view('customer.payment.booking', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function saveGuestInformation(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $mobileNo = $request->input('countryCode').''.$request->input('phone');
            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/save/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNo' => $request->input('phone'),
                    'countryCode' => $request->input('countryCode'),
                    'specialRequest' => $request->input('specialRequest'),
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] != 'Validation Error')
            {
                $encryptedId = Crypt::encryptString($id);
                return redirect('/payment/'.$encryptedId);
            }
            else
            {
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payment($id)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $transaction = json_decode($response->getBody()->getContents(),true);

            $checkAvailability = $client->request('GET', env('API_URL') . '/customer/checkAvailability/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $checkAvailability = json_decode($checkAvailability->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/room/reviews/' . $transaction['roomTypeId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);

            return view('customer.payment.method', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews,
                'checkAvailability' => $checkAvailability
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payWithMasayaPointsSendOtp(OtpServices $otpServices, $id)
    {
        try
        {
            $emailBody = [
                'subject' => 'Pay with Masaya Points - OTP',
                'body' => 'To purchase with masaya points, please use the following one-time PIN:'
            ];
            $otpServices->generateOTP(Auth::id(), $emailBody);

            return redirect('/payment/otp/'.$id);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function paymentResendOtp(OtpServices $otpServices)
    {
        try
        {
            $emailBody = [
                'subject' => 'Pay with Masaya Points - OTP',
                'body' => 'To purchase with masaya points, please use the following one-time PIN:'
            ];
            $otpServices->resendOtp(Auth::id(), $emailBody);

            return back();

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function paymentOtp(Request $request, OtpServices $otpServices, $id)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/hotel/reviews/' . $transaction['hotel']['id'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);

            return view('customer.payment.otp', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function paymentOtpLogin(Request $request, OtpServices $otpServices, $id)
    {
        try
        {
            $userId = Auth::id();
            $otpLogin = $otpServices->otpLogin($request->input('otp'), $userId);
            if($otpLogin == 'OK')
            {
                return redirect('payment/masayaPoints/'.$id);
            }
            else
            {
                // $otpLogin = json_decode($otpLogin,true);
                return redirect()->back()->withInput()->with([
                    'otpMessage' => $otpLogin,
                    'pageType' => 'withHeader',
                ]);
            }

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function payWithMasayaPoints($id)
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/customer/profile/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $profile = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/hotel/reviews/' . $transaction['hotel']['id'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);
            $noOfReviews = count($reviews['hotelUserReviews']);

            return view('customer.payment.masayaPoints', [
                'profile' => $profile['profile'],
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function confirmMasayaPointsPayment(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $masayaPoints = Crypt::decryptString($request->input('masayaPoints'));

            $response = $client->request('PUT', env('MASAYA_POINT_API_URL') . '/member/deduct/' . Auth::id(),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],'json' => [
                    'masayaPoints' => $masayaPoints
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/confirm/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentMethod' => 'Masaya Points',
                    'amountPaid' => $masayaPoints,
                    'paymentReferenceNo' => Str::random(20),
                    'currency' => 'MP',
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect('/listBooking')->with(['status' => 'You have secured a booking with us.']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function confirmBankPayment(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $transactionId = Crypt::decryptString($id);
            $paymentReferenceNo = Str::random(20);
            $amountPaid = Crypt::decryptString($request->input('amountPaid'));
            // $currency = !empty(Session::get('currency')) ? Session::get('currency') : 'PHP';
            $currency = 'PHP';
            
            $rrn = $client->request('POST', env('API_URL') . '/customer/saveReferenceNo/' . $transactionId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentReferenceNo' => $paymentReferenceNo,
                ]
            ]);

            $transaction = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $transactionId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentReferenceNo' => $paymentReferenceNo,
                ]
            ]);
            
            $transaction = json_decode($transaction->getBody()->getContents(),true);

            $checkAvailability = $client->request('GET', env('API_URL') . '/customer/checkAvailability/' . $transactionId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $checkAvailability = json_decode($checkAvailability->getBody()->getContents(),true);
            if($checkAvailability['message'] == 'Validation Error'){
                return redirect()->back()->withInput()->with([
                    'response' => $checkAvailability,
                    'pageType' => 'withHeader',
                ]);
            } 

            $items = [];
            $item = $transaction['transaction']['transaction_deal'][0]['transaction_hotel_detail'][0];
            // foreach($transaction['transaction']['transaction_deal'][0]['transaction_hotel_detail'] as $item)
            // {
                $rooms = [
                    'amount' => ['value' => $item['room']['sellingPrice'], 'description' => 'per night'],
                    'totalAmount' => ['value' => $amountPaid],
                    'name' => $transaction['hotel']['hotelName'].' - '.$transaction['room']['room_type']['type'],
                    'code' => "".$item['roomId']."",
                    'description' => 'Hotel Room Reservation',
                    'quantity' => "".$item['count']."",
                ];

                array_push($items, $rooms);
            // }

            $transactionDetails = [
                'successRedirectUrl' => env('APP_URL')."/payment/success/".$paymentReferenceNo."/".$id,
                'failureRedirectUrl' => env('APP_URL')."/payment/".$id,
                'items' => $items,
                'transaction' => $transaction,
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

    public function paymentSuccess($paymentReferenceNo, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', env('API_URL') . '/paymaya/success/' . $paymentReferenceNo,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $paymaya = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/confirm/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentMethod' => $paymaya[0]['fundSource']['details']['scheme'], // this should come from payment gateway
                    'amountPaid' => $paymaya[0]['amount'], // this should come from payment gateway
                    'paymentReferenceNo' => $paymentReferenceNo, // this should come from payment gateway
                    'currency' => $paymaya[0]['currency'],
                ]
            ]);

            return redirect('/listBooking')->with(['status' => 'You have secured a booking with us.']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    // public function confirmPaymentViaXendit(Request $request, $id)
    // {
    //     try {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $transactionId = Crypt::decryptString($id);
    //         $paymentReferenceNo = Str::random(20);
    //         $amountPaid = Crypt::decryptString($request->input('amountPaid'));
    //         $currency = !empty(Session::get('currency')) ? Session::get('currency') : 'PHP';

    //         $rrn = $client->request('POST', env('API_URL') . '/customer/saveReferenceNo/' . $transactionId,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //             'json' => [
    //                 'paymentReferenceNo' => $paymentReferenceNo,
    //             ]
    //         ]);

    //         $transaction = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $transactionId,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //         ]);
            
    //         $transaction = json_decode($transaction->getBody()->getContents(),true);
    //         $items = [];
    //         foreach($transaction['transaction']['transaction_deal'][0]['transaction_hotel_detail'] as $item)
    //         {
    //             $rooms = [
    //                 'amount' => ['value' => $item['room']['sellingPrice'], 'description' => 'per night'],
    //                 'totalAmount' => ['value' => $amountPaid],
    //                 'name' => $transaction['hotel']['hotelName'].' - '.$transaction['room']['room_type']['type'],
    //                 'code' => "".$item['roomId']."",
    //                 'description' => 'Hotel Room Reservation',
    //                 'quantity' => "".$item['count']."",
    //             ];

    //             array_push($items, $rooms);
    //         }

            
    //         $successRedirectUrl = env('APP_URL')."/payment/xendit/success/".$paymentReferenceNo."/".$id;
    //         $failureRedirectUrl = env('APP_URL')."/payment/".$id;
    //         $response = $client->request('POST', 'https://api.xendit.co/v2/invoices',[
    //             'headers' => [
    //                 'Content-Type' => 'application/json',
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Basic '.base64_encode(env('XND_KEY')),
    //             ],
    //             'json' => [
    //                 // 'currency' => $currency,
    //                 'external_id' => $paymentReferenceNo,
    //                 'amount' => $amountPaid,
    //                 'description' => 'Voucher Purchase',
    //                 'invoice_duration' => 86400,
    //                 'customer' => [
    //                     'mobile_number' => Auth::user()->mobileNumber,
    //                 ],
    //                 'customer_notification_preference' => [
    //                     'invoice_created' => [
    //                         'sms',
    //                     ],
    //                     'invoice_reminder' => [
    //                         'sms',
    //                     ],
    //                     'invoice_paid' => [
    //                         'sms',
    //                     ],
    //                     'invoice_expired' => [
    //                         'sms',
    //                     ]
    //                 ],
    //                 'success_redirect_url' => $successRedirectUrl,
    //                 'failure_redirect_url' => $failureRedirectUrl,
    //             ]
    //         ]);        
    //         $response = json_decode($response->getBody()->getContents(),true);

    //         return redirect($response['invoice_url']);
    //     }
    //     catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    public function confirmEpicPointsPayment(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $amountPaid = Crypt::decryptString($request->input('amountPaid'));
            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/confirm/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'paymentMethod' => 'Epic Points', // this should come from payment gateway
                    'amountPaid' => $amountPaid, // this should come from payment gateway
                    'paymentReferenceNo' => Str::random(8), // this should come from payment gateway
                    'currency' => !empty(Session::get('currency')) ? Session::get('currency') : 'PHP',
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
            // return $response;
            return redirect('/listBooking')->with(['status' => 'You have secured a booking with us.']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function listBooking()
    {
        try
        {
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $response = $client->request('GET', env('API_URL') . '/transaction/getAllBookings/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $bookings = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/user/'. $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $tours = json_decode($response->getBody()->getContents(),true);

            return view('customer.profile.listBooking', [
                'bookings' => $bookings['transactions'],
                'paid' => $bookings['paid'], 
                'used' => $bookings['used'], 
                'cancelled' => $bookings['cancelled'],
                'cancelledByMasaya' => $bookings['cancelledByMasaya'], 
                'earn' => $bookings['earn'], 
                'status' => !empty(Session::get('status')) ? Session::get('status') : null,
                'tours' => $tours['transactions']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function bookingDetail($id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/room/reviews/' . $transaction['room']['roomTypeId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);

            $cleanliness = ($reviews['reviews'][0]['cleanliness'] / 5) * 100;
            $facilities = ($reviews['reviews'][0]['facilities'] / 5) * 100;
            $valueForMoney = ($reviews['reviews'][0]['valueForMoney'] / 5) * 100;
            $service = ($reviews['reviews'][0]['service'] / 5) * 100;
            $location = ($reviews['reviews'][0]['location'] / 5) * 100;
            $noOfReviews = count($reviews['hotelUserReviews']);

            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $earn = TransactionStatus::earn();
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();

            return view('customer.profile.bookingDetail', [
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'nights' => $transaction['nights'],
                'noOfRooms' => $transaction['noOfRooms'],
                'hotel' => $transaction['hotel'],
                'room' => $transaction['room'],
                'reviews' => $reviews,
                'noOfReviews' => $noOfReviews,
                'paid' => $paid,
                'used' => $used,
                'earn' => $earn,
                'cancelled' => $cancelled,
                'cancelledByMasaya' => $cancelledByMasaya,
                'cleanliness' => $cleanliness,
                'facilities' => $facilities,
                'valueForMoney' => $valueForMoney,
                'service' => $service,
                'location' => $location,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function cancelBooking(Request $request, $id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/cancel/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'reasonForCancellation' => $request->input('reasonForCancellation'),
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect('/listBooking')->with(['status' => 'Booking was successfully cancelled.']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function submitReview(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $roomTypeId = Crypt::decryptString($request->input('roomTypeId'));
            $response = $client->request('POST', env('API_URL') . '/hotelUserReviews/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'hotelId' => $id,
                    'userId' => $userId,
                    'roomTypeId' => $roomTypeId,
                    'reviews' => $request->input('review'),
                    'cleanliness' => $request->input('cleanlinessRating'),
                    'facilities' => $request->input('facilitiesRating'),
                    'valueForMoney' => $request->input('valueMoneyRating'),
                    'service' => $request->input('serviceRating'),
                    'location' => $request->input('locationRating'),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] == 'Validation Error'){
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $transactionId = Crypt::decryptString($request->input('transactionId'));
            $review = $client->request('POST', env('API_URL') . '/customer/reviewHotelBooking/' . $transactionId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $review = json_decode($review->getBody()->getContents(),true);
            return redirect('/listBooking')->with(['status' => 'Thank you for your feedback!']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function submitVoucherReview(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()->id;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', env('API_URL') . '/voucherUserReview',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'voucherId' => $id,
                    'userId' => $userId,
                    'review' => $request->input('review'),
                    'facility' => $request->input('facility'),
                    'valueForMoney' => $request->input('goodValue'),
                    'service' => $request->input('qualityOfService'),
                    'safetyMeasures' => $request->input('safetyMeasure'),
                ]
            ]);        
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] == 'Validation Error'){
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $transactionId = Crypt::decryptString($request->input('transactionId'));
            $review = $client->request('POST', env('API_URL') . '/customer/reviewHotelBooking/' . $transactionId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $review = json_decode($review->getBody()->getContents(),true);
            return redirect('/listBooking#containerTour')->with(['status' => 'Thank you for your feedback!']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    // public function successXenditPayment($paymentReferenceNo, $id)
    // {
    //     try {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $id = Crypt::decryptString($id);
    //         $response = $client->request('GET', 'https://api.xendit.co/v2/invoices/?external_id='.$paymentReferenceNo, [
    //             'headers' => [
    //                 'authorization' => 'Basic '.base64_encode(env('XND_KEY')),
    //                 'accept' => 'application/json',
    //             ],
    //           ]);
    //         $response = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/confirm/' . $id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //             'json' => [
    //                 'paymentMethod' => $response[0]['payment_method'], // this should come from payment gateway
    //                 'amountPaid' => $response[0]['amount'], // this should come from payment gateway
    //                 'paymentReferenceNo' => $paymentReferenceNo, // this should come from payment gateway
    //                 'currency' => $response[0]['currency'],
    //             ]
    //         ]);

    //         return redirect('/listBooking')->with(['status' => 'You have secured a booking with us.']);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage());
    //     }
    // }

    public function payWithEpicPoints($tid)
    {
        try {
            return view('customer.payment.epicPoints', [
                'tid' => $tid
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicPoints(Request $request, $tid)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($tid);
            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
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

               return redirect('/payment/epicPoints/confirm/otp/'.$tid.'?refId='.$data['response']['refId'].'&digits='.$data['response']['last4Digits'].'&memId='.Crypt::encryptString($request->input('memberId')));
            }

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function epicPointsOtp(Request $request, $tid)
    {
        try {
            $data = [
                'refId' => $request->get('refId'),
                'digits' => $request->get('digits'),
                'memId' => $request->get('memId') // encrypted
            ];

            return view('customer.payment.epicOtp', [
                'data' => $data,
                'tid' => $tid
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function confirmEpicOtp(Request $request, $tid)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($tid);
            $paymentReferenceNo = Str::random(20);

            $response = $client->request('GET', env('API_URL') . '/customer/book/hotel/details/' . $id,[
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

                $response = $client->request('POST', env('API_URL') . '/customer/book/hotel/confirm/' . $id,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                    'json' => [
                        'paymentMethod' => 'Epic Points', 
                        'amountPaid' => $transaction['transaction']['totalPrice'],
                        'paymentReferenceNo' => $paymentReferenceNo,
                        'currency' => 'EP',
                    ]
                ]);
                return redirect('/listBooking')->with(['status' => 'You have secured a booking with us.']);
            }

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function tourBookingDetails($id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $transaction = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/public/voucherUserReview/active/' . $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package']['voucherId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $reviews = json_decode($response->getBody()->getContents(),true);

            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $earn = TransactionStatus::earn();

            return view('customer.profile.tourBookingDetail', [
                'transaction' => $transaction['transaction'],
                'travelPackage' => $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package'],
                'transactionDetails' => $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'],
                'paid' => $paid,
                'used'=> $used,
                'earn' => $earn,
                'noOfVouchers' => count($transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail']),
                'reviews' => $reviews['reviews'], 
                'voucherReviews' => $reviews['voucherReviews'], 
                'noOfReviews' => count($reviews['voucherReviews']),
                'service' => ($reviews['reviews'][0]['service'] / 5) * 100,
                'facility' => ($reviews['reviews'][0]['facility'] / 5) * 100,
                'valueForMoney' => ($reviews['reviews'][0]['valueForMoney'] / 5) * 100,
                'safetyMeasures' => ($reviews['reviews'][0]['safetyMeasures'] / 5) * 100,
                'average' =>  $reviews['average'], 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
