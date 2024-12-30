<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\Hotel;
use App\Models\VoucherSale;
use App\Models\VoucherClaimStatus;
use Illuminate\Support\Str;
use App\Models\Invoice;

class VoucherController extends Controller
{

    public function allCategories(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $hotel = Hotel::where('subdomain', $request->hotel)->first(); 
            $response = $client->request('GET', env('API_URL') . '/voucher/byHotel/' . $hotel->id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
            $vouchers = json_decode($response->getBody()->getContents(),true);   

            return view('regularUser.allCategories', [
                'vouchers' => $vouchers,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show(Request $request)
    {
        try
        {
            $id = Crypt::decryptString($request->id);
            $voucherSaleCount = VoucherSale::where('voucherId', $id)->count();
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', env('API_URL') . '/voucher/deals/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
                   
            $voucher = json_decode($response->getBody()->getContents(),true);

            $cartArray = array();
            $favoriteArray = array();
            if(Auth::guard('customer')->check())
            {
                $customerId = Auth::guard('customer')->id(); 
                $token = Auth::user()->createToken('auth_token')->plainTextToken;
                $response = $client->request('GET', env('API_URL') . '/cart/' . $customerId ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);   
                $carts = json_decode($response->getBody()->getContents(),true);
                foreach($carts['cart'] as $cart)
                {
                    array_push($cartArray, $cart['voucherId']);
                }

                $response = $client->request('GET', env('API_URL') . '/favorites/' . $customerId,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);   
                       
                $favorites = json_decode($response->getBody()->getContents(),true);
                foreach($favorites['favorite'] as $favorite)
                {
                    array_push($favoriteArray, $favorite['voucherId']);
                }
            }

            $price = $voucher['voucher']['originalPrice'] - ($voucher['voucher']['originalPrice'] * ($voucher['voucher']['percentDiscount']/100));
            $promoEnd = date('M d, Y', strtotime($voucher['voucher']['promoEnd']));
            // return view('regularUser.voucherItem', [
            //     'voucher' => $voucher['voucher'],
            //     'price' => $price,
            //     'cart' => $cartArray,
            //     'favorites' => $favoriteArray,
            //     'voucherSaleCount' => $voucherSaleCount,
            //     'promoEnd' =>$promoEnd
            // ]);
            return view('regularUser.templateProduct', [
                'voucher' => $voucher['voucher'],
                'price' => $price,
                'cart' => $cartArray,
                'favorites' => $favoriteArray,
                'voucherSaleCount' => $voucherSaleCount,
                'promoEnd' =>$promoEnd
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function showByCategory(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $id = Crypt::decryptString($request->id);
            $response = $client->request('GET', env('API_URL') . '/voucher/byCategory/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
                   
            $vouchers = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucher/category/details/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);

            $category = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/voucher/category/popular/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);   
                   
            $popular = json_decode($response->getBody()->getContents(),true);

            return view('regularUser.category', [
                'vouchers' => $vouchers,
                'category' => $category['category'],
                'popularVoucher' => $popular['voucherSales']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function buyVoucher(Request $request)
    {
        try
        {
            $id = Crypt::decryptString($request->id);
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', env('API_URL') . '/voucher/deals/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ]
            ]);
            $voucher = json_decode($response->getBody()->getContents(),true);

            $price = $voucher['voucher']['originalPrice'] - ($voucher['voucher']['originalPrice'] * ($voucher['voucher']['percentDiscount']/100));
            return view('regularUser.voucherCheckout', [
                'voucher' => $voucher['voucher'],
                'price' => $price,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function checkoutVoucher(Request $request)
    {
        try
        {
            $id = Crypt::decryptString($request->input('id'));
            $mobileNo =Auth::guard('customer')->user()->mobileNumber;
            $mobileNo = '+63'.substr($mobileNo, 1);
            $referenceNo = 'inv-'.Str::random(20);
            $checker = Invoice::where('referenceNo', $referenceNo)->first();
            if($checker)
            {
                $referenceNo = 'inv-'.Str::random(20);
            }

            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', env('API_URL') . '/voucher/' .$id ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);
            $voucher = json_decode($response->getBody()->getContents(),true);
            $price = $voucher['voucher']['originalPrice'] - ($voucher['voucher']['originalPrice'] * ($voucher['voucher']['percentDiscount']/100));
            $items = array();
            $item = [
                'name' => $voucher['voucher']['voucherName'],
                'quantity' => $request->input('quantity'),
                'price' => $price,
                'category' => $voucher['voucher']['voucher_category']['category'],
                'url' => 'http://'.$request->hotel.'.localhost:8081/voucher/deals/'.Crypt::encrypt($voucher['voucher']['id']),
            ];
            
            array_push($items,$item);

            $response = $client->request('POST', env('API_URL') . '/payment/invoice/store' ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'referenceNo' => $referenceNo,
                    'amount' => $request->input('totalPriceVal'),
                    'hotel' => $request->hotel,
                    'mobileNo' => $mobileNo,
                    'items' => $items,
                    'successCallbackUrl' => route('voucherSuccess', ['hotel' => $request->hotel, 'voucherId' => $id, 'quantity' => $request->input('quantity') , 'referenceNo' => $referenceNo]),
                    'failCallbackUrl' => route('voucherFail', ['hotel' => $request->hotel])
                ]
            ]);   
                
            $invoice = json_decode($response->getBody()->getContents(),true);
            return redirect($invoice['invoice_url']);


        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function checkoutSuccess(Request $request)
    {
        try
        {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $customerId = Auth::guard('customer')->id();
            $hotelId = Auth::guard('customer')->user()->hotelId;
            $purchaseStatusId = VoucherClaimStatus::getPurchaseStatusId();

            $response = $client->request('POST', env('API_URL') . '/invoice/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'referenceNo' => $request->input('referenceNo'),
                ]
            ]);
            $invoice = json_decode($response->getBody()->getContents() ,true);
            $response = $client->request('POST', env('API_URL') . '/vouchersales/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'customerId' => $customerId,
                    'hotelId' => $hotelId,
                    'voucherId' => $request->input('voucherId'),
                    'purchaseDate' => date('Y-m-d'),
                    'claimStatusId' => $purchaseStatusId,
                    'invoiceId' => $invoice['invoice']['id'],
                    'quantity' => $request->input('quantity')
                ]
            ]);

            return redirect('/profile#nav-voucher');

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function checkoutFail(Request $request)
    {
        return view('regularUser/paymentFail', []);
    }
}
