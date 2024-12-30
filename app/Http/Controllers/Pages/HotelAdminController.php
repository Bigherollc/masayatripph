<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use GuzzleHttp\Middleware;
use Session;
use App\Models\UserRole;
use App\Models\Hotel;
use App\Models\User;
use App\Models\Voucher;
use App\Models\VoucherCategory;

class HotelAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/hoteladmin/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);  

            // if(Auth::user()->userRole[0]->roleId == 1)
            // {
            //     $response = $client->request('GET', env('API_URL') . '/user/hoteladmin/all',[
            //         'headers' => [
            //             'Accept' => 'application/json',
            //             'Authorization' => 'Bearer ' . $token,
            //         ]
            //     ]);        
            // }
            // else
            // {
            //     $hotelId = Auth::user()->userRole[0]->hotelId;
            //     $response = $client->request('GET', env('API_URL') . '/user/hoteladmin/hotel/' . $hotelId,[
            //         'headers' => [
            //             'Accept' => 'application/json',
            //             'Authorization' => 'Bearer ' . $token,
            //         ]
            //     ]);    
            // }
            $users = json_decode($response->getBody()->getContents(),true);      

            return view('users.hotelAdmin.index', [
                'pageType' => 'withHeader', 
                'users' => $users,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }

    public function create(Request $request)
    {
        try {

            $hotelName = "";
            if(Auth::user()->userRole[0]->roleId != 1)
            {
               $hotelName = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->hotelName;
            }
            
            $hotels = Hotel::all();
            
            return view('users.hotelAdmin.new', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels,
                'hotelName' => $hotelName
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('POST', env('API_URL') . '/user/hoteladmin/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotel' => $request->input('hotel'),
                ]
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($id, Request $request)
    {
        try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/' . $request->id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);              
            $user = json_decode($response->getBody()->getContents(),true);

            $hotelName = "";
            if(Auth::user()->userRole[0]->roleId != 1)
            {
               $hotelName = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->hotelName;
            }
            
            $hotels = Hotel::all();

            return view('users.hotelAdmin.show', [
                'pageType' => 'withHeader', 
                'user' => $user,
                'hotels' => $hotels,
                'hotelName' => $hotelName,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request)
    {
         try {
            
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];
           
            $response = $client->request('POST', env('API_URL') . '/user/hoteladmin/update',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'id' => $request->input('id'),
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNumber' => $request->input('mobileNumber'),
                    'hotel'  => $request->input('hotel'),
                ]
            ]);              
            $response = json_decode($response->getBody()->getContents(),true);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader', 
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function ownedHotelVouchers()
    {
        $hotelId = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->id;
        $vouchers = Voucher::where('hotelId', $hotelId)->get();
        $categories = VoucherCategory::where('hotelId', $hotelId)->get();
        $hotel = Hotel::where('id', $hotelId)->first();

        return view('voucher.hotelAdmin.hotelAdminVoucherList', [
            'pageType' => 'withHeader', 
            'vouchers' => $vouchers,
            'hotel' => $hotel,
            'categories' => $categories
        ]);
    }

    public function editHotelVouchers($id)
    {
        $voucherId = Crypt::decryptString($id);
        $voucher = Voucher::with('hotel.voucher')->with('voucherCategory.voucher')->where('id', $voucherId)->first();
        $categories = VoucherCategory::where('hotelId', $voucher->hotelId)->get();
        $discountedPrice = $voucher->originalPrice - ($voucher->originalPrice * ($voucher->percentDiscount / 100));

        return view('voucher.hotelAdmin.editHotelAdminVoucher', [
            'pageType' => 'withHeader', 
            'voucher' => $voucher,
            'categories' => $categories,
            'discountedPrice' => $discountedPrice
        ]);
    }

    public function showVoucherHotelAdminCategory()
    {
        $hotelId = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->id;
        $categories = VoucherCategory::where('hotelId', $hotelId)->get();
        $hotel = Hotel::where('id', $hotelId)->first();
        return view('voucherCategory.hotelAdmin.list', [
            'pageType' => 'withHeader', 
            'categories' => $categories,
            'hotel' => $hotel
        ]);
    }

    public function editVoucherHotelAdminCategory($id)
    {
        $hotelId = Crypt::decryptString($id);
        $category = VoucherCategory::with('hotel.voucherCategory')->where('id', $hotelId)->first();
        return view('voucherCategory.hotelAdmin.edit', [
            'pageType' => 'withHeader', 
            'category' => $category
        ]);
    }

}
