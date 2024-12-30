<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\VoucherClaimStatus;
use App\Models\Invoice;
use App\Models\Hotel;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            $response = $client->request('GET', env('API_URL') . '/cart/' . $customerId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $cart = json_decode($response->getBody()->getContents(),true);

            $ctr = 0;
            foreach($cart['hotelCart'] as $cartDetails)
            {
                $hotelCart = $cartDetails['transaction_deal'][0]['transaction_hotel_detail'][0]['room'];
                if($hotelCart['discount_rate'] != null)
                {
                    $cart['hotelCart'][$ctr]['discount'] = $hotelCart['sellingPrice'] * ($hotelCart['discount_rate']['rate'] / 100);
                    $cart['hotelCart'][$ctr]['discountedPrice'] = $hotelCart['sellingPrice'] - $cart['hotelCart'][$ctr]['discount'];
                }
                else
                {
                    $cart['hotelCart'][$ctr]['discount'] = 0;
                    $cart['hotelCart'][$ctr]['discountedPrice'] = $hotelCart['sellingPrice'];
                }
                $ctr++;
            }

            // return $cart;

            return view('customer.cart.index', [
                'hotelCarts' => $cart['hotelCart'],
                'tourCarts' => $cart['tourCart']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    

    public function store(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::user()->id;
            if(strpos($request->input('date'), 'to'))
            {
                $date = explode(' to ', $request->input('date'));
            }
            else
            {
                $date[0] = $request->input('date');
                $date[1] = date('Y-m-d', strtotime('+1 day '.$request->input('date')));
            }
            $response = $client->request('POST', env('API_URL') . '/customer/book/hotel' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'userId' => $customerId,
                    'date' => $request->input('date'),
                    'rooms' => $request->input('rooms'),
                    'noOfRooms' => $request->input('noOfRooms'),
                    'totalPrice' => $request->input('originalTotalPrice'),
                    'subtotal' => $request->input('originalSubtotal'),
                    'checkIn' => date('Y-m-d', strtotime($date[0])),
                    'checkOut' => date('Y-m-d', strtotime($date[1]))
                ]
            ]);   
                
            $response = json_decode($response->getBody()->getContents(),true);
            if($response['message'] == 'DB Error'){
                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            } else {
                return redirect('/checkOut/'.Crypt::encryptString($response['transactionId']));
            }
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
    
    public function delete($id)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', env('API_URL') . '/cart/room/delete/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $cart = json_decode($response->getBody()->getContents(),true);
            return $cart;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    // public function addQuantity(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('PUT', env('API_URL') . '/cart/add/quantity/' . $request->id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);   
                   
    //         $cart = json_decode($response->getBody()->getContents(),true);
    //         return $cart;

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function subQuantity(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('PUT', env('API_URL') . '/cart/sub/quantity/' . $request->id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);   
                   
    //         $cart = json_decode($response->getBody()->getContents(),true);
    //         return $cart;

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function updateQuantity(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('PUT', env('API_URL') . '/cart/update/quantity/' . $request->id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //             'json' => [
    //                 'quantity' => $request->quantity
    //             ]
    //         ]);   
                   
    //         $cart = json_decode($response->getBody()->getContents(),true);
    //         return $cart;

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function delete(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('DELETE', env('API_URL') . '/cart/delete/' . $request->id,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ]
    //         ]);   
                   
    //         $cart = json_decode($response->getBody()->getContents(),true);
    //         return $cart;

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function store(Request $request)
    // {
    //     try
    //     {

    //         $hotel = Hotel::where('subdomain', $request->hotel)->first(); 
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('POST', env('API_URL') . '/cart/store' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ], 
    //             'json' => [
    //                 'hotelId' => $hotel->id,
    //                 'voucherId' => Crypt::decryptString($request->input('voucherId')),
    //                 'customerId' => Auth::guard('customer')->id(),
    //                 'quantity' => 1
    //             ]
    //         ]);   
                   
    //         $cart = json_decode($response->getBody()->getContents(),true);
    //         return redirect('/cart');

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function checkout(Request $request)
    // {
    //     try
    //     {
    //         $mobileNo =Auth::guard('customer')->user()->mobileNumber;
    //         $mobileNo = '+63'.substr($mobileNo, 1);
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;

    //         $referenceNo = 'inv-'.Str::random(20);
    //         $checker = Invoice::where('referenceNo', $referenceNo)->first();
    //         if($checker)
    //         {
    //             $referenceNo = 'inv-'.Str::random(20);
    //         }

    //         // Get Items
    //         $items = array();
    //         $voucherDetails = array();
    //         $cartId = array();
    //         $ctr = 0;
    //         while($ctr < count($request->input('id')))
    //         { 
    //             $response = $client->request('GET', env('API_URL') . '/cart/get/' . $request->input('id')[$ctr] ,[
    //                 'headers' => [
    //                     'Accept' => 'application/json',
    //                     'Authorization' => 'Bearer ' . $token,
    //                 ], 
    //             ]);

    //             $cart = json_decode($response->getBody()->getContents(),true);
    //             $price = $cart['cart']['voucher']['originalPrice'] - ($cart['cart']['voucher']['originalPrice'] * ($cart['cart']['voucher']['percentDiscount'] / 100));
    //             $item = [
    //                 'name' => $cart['cart']['voucher']['voucherName'],
    //                 'quantity' => $cart['cart']['quantity'],
    //                 'price' => $price,
    //                 'category' => $cart['cart']['voucher']['voucher_category']['category'],
    //                 'url' => 'http://'.$request->hotel.'.localhost:8081/voucher/deals/'.Crypt::encrypt($cart['cart']['voucherId']),
    //             ];

    //             $voucherSales = [
    //                 'voucherId' => $cart['cart']['voucherId'],
    //                 'quantity' => $cart['cart']['quantity']
    //             ];

    //             array_push($items, $item);
    //             array_push($voucherDetails, $voucherSales);
    //             array_push($cartId, $cart['cart']['id']);
    //             $ctr++;
    //         }

    //         $response = $client->request('POST', env('API_URL') . '/payment/invoice/store' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ], 
    //             'json' => [
    //                 'referenceNo' => $referenceNo,
    //                 'amount' => $request->input('amount'),
    //                 'hotel' => $request->hotel,
    //                 'mobileNo' => $mobileNo,
    //                 'items' => $items,
    //                 'successCallbackUrl' => route('success', ['hotel' => $request->hotel, 'voucherDetails' => $voucherDetails, 'cartId' => $cartId, 'referenceNo' => $referenceNo, 'items' => $items]),
    //                 'failCallbackUrl' => route('fail', ['hotel' => $request->hotel])
    //             ]
    //         ]);   
                
    //         $invoice = json_decode($response->getBody()->getContents(),true);
    //         return redirect($invoice['invoice_url']);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }



    // public function checkoutSuccess(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $customerId = Auth::guard('customer')->id();
    //         $hotelId = Auth::guard('customer')->user()->hotelId;

    //         // Add to Invoices
    //         $response = $client->request('POST', env('API_URL') . '/invoice/store',[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ],
    //             'json' => [
    //                 'referenceNo' => $request->input('referenceNo'),
    //             ]
    //         ]);
    //         $invoice = json_decode($response->getBody()->getContents() ,true);

    //         // Add to Voucher Sales
    //         $purchaseStatusId = VoucherClaimStatus::getPurchaseStatusId();
    //         $ctr = 0;
    //         while($ctr < count($request->input('voucherDetails')))
    //         {
    //             $response = $client->request('POST', env('API_URL') . '/vouchersales/store',[
    //                 'headers' => [
    //                     'Accept' => 'application/json',
    //                     'Authorization' => 'Bearer ' . $token,
    //                 ],
    //                 'json' => [
    //                     'customerId' => $customerId,
    //                     'hotelId' => $hotelId,
    //                     'voucherId' => $request->input('voucherDetails')[$ctr]['voucherId'],
    //                     'purchaseDate' => date('Y-m-d'),
    //                     'claimStatusId' => $purchaseStatusId,
    //                     'invoiceId' => $invoice['invoice']['id'],
    //                     'quantity' => $request->input('voucherDetails')[$ctr]['quantity'],
    //                 ]
    //             ]);

    //             // Update Cart Status to Inactive
    //             $response = $client->request('PUT', env('API_URL') . '/cart/deactivate/' . $request->input('cartId')[$ctr],[
    //                 'headers' => [
    //                     'Accept' => 'application/json',
    //                     'Authorization' => 'Bearer ' . $token,
    //                 ]
    //             ]);
    //             $ctr++;
    //         }

    //         return redirect('/profile#nav-voucher');

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function checkoutFail()
    // {
    //     return view('regularUser/paymentFail', []);
    // }

    // public function placeOrder(Request $request)
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $token = Auth::user()->createToken('auth_token')->plainTextToken;
    //         $response = $client->request('POST', env('API_URL') . '/payment/customer/store' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ], 
    //             'json' => [
    //                 'firstName' => $request->input('firstName'),
    //                 'lastName' => $request->input('lastName'),
    //                 'email' => $request->input('email'),
    //                 'mobileNo' => $request->input('mobileNo'),
    //             ]
    //         ]);   
                   
    //         $customer = json_decode($response->getBody()->getContents(),true);

    //         $response = $client->request('POST', env('API_URL') . '/payment/customer/ewallet' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //                 'Authorization' => 'Bearer ' . $token,
    //             ], 
    //             'json' => [
    //                 'customerId' => $customer['id'],
    //                 'hotel' => $request->hotel,
    //             ]
    //         ]);   
                   
    //         $paymentMethod = json_decode($response->getBody()->getContents(),true);


    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }

    // public function mockCheckout()
    // {
    //     try
    //     {
    //         $client = new \GuzzleHttp\Client();
    //         $response = $client->request('POST', env('API_URL') . '/mock/invoice/store' ,[
    //             'headers' => [
    //                 'Accept' => 'application/json',
    //             ]
    //         ]);   
                
    //         $invoice = json_decode($response->getBody()->getContents(),true);
    //         return redirect($invoice['invoice_url']);

    //     } catch (ClientException $e) { 
    //         throw new \Exception($e->getMessage()); 
    //     }
    // }
}
