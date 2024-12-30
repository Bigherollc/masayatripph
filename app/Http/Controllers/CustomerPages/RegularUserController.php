<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use App\Models\Hotel;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use URL;

class RegularUserController extends Controller
{
    public function index()
    {
        try {           

            $host = request()->getHost();

            // Split the host into parts using dot as a separator
            $hostParts = explode('.', $host);
        
            // Check if there's at least one part (a subdomain)
            if (count($hostParts) >= 2) {
                // The first part is the subdomain
                $subdomain = $hostParts[0];
            }

            $hotel = Hotel::where('subdomain', $subdomain)->first();

            if ($hotel) {
                $hotelId= $hotel->id; // Return the id of the hotel
                
                return view('regularUser.register', [
                    'pageType' => 'withHeader', 
                    'hotelId' => $hotelId,
                ]);

            } else {
                return null; // No hotel with the subdomain "kinghotel" found
            }
            
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

    }
    public function store(Request $request)
    {
        try {
            $hotel = Hotel::where('subdomain', $request->hotel)->first();
            $validator = Validator::make($request->all(), [
                'mobileNumber' => 'required|numeric|unique:customers'
            ]);
    
            if($validator->fails())
            {
                return back()->with(['error' => $validator->messages()->all()]);
            }

            $generatedPassword = 'customer4one';
     
            $user = new Customer([
                'mobileNumber' => '0'.$request->input('mobileNumber'),
                'password' => bcrypt($generatedPassword),
                'hotelId' => $hotel->id,
                'status' => 1,
            ]);
            $user->save();  

            return back()->with(['success' => 'Account Successfully Added!']);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function login(Request $request)
    {
        $baseUrl = URL::to('/');
    
        $mobileNumber = '0'.$request->input('mobileNumber'); 

        $customer = Customer::where('mobileNumber', $mobileNumber)->first();
        
        if ($customer) {

            $client =  new \GuzzleHttp\Client();
            $response = $client->request('POST', "https://rest-portal.promotexter.com/twofa/generate?apiKey=36d760d5388b3d807fcc5ac28231c850&apiSecret=36d5ce1f82af72334250ee2aabcc4b6a&from=OOZ INFO&to={$mobileNumber}&message=Your One Time Password (OTP) is %code%. Gamitin ito upang ma-validate ang iyong pag login sa VMS.&codelength=6&codetype=numeric&expiration=500",
            [
                'headers' => [
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'apiKey' => '36d760d5388b3d807fcc5ac28231c850',
                    'apiSecret' => '36d5ce1f82af72334250ee2aabcc4b6a',
                    'from' => 'OOZ INFO',
                    'to' => $mobileNumber,
                    'message' => 'Your One Time Password (OTP) is %code%. Gamitin ito upang ma-validate ang iyong pag login sa VMS.',
                    'codelength' => 6,
                    'codetype' => 'numeric',
                    'expiration' => 500,
                ]
            ]);
            $response = json_decode($response->getBody()->getContents(), true);
            $tid = $response["data"]["id"];


            if(Auth::guard('customer')->attempt(['mobileNumber' => $mobileNumber, 'password' => 'customer4one']))
            {
                return redirect('regularUser/otpLogin')->with('tid',$tid)->with('mobileNumber',$mobileNumber)->with('response', $response)->with('baseUrl', $baseUrl);
            }
        } else {
            
            return back()->with(['loginError' => 'Mobile Number is not registered']);
            // return response()->json(['message' => 'Mobile number is not registered'], 200);
        }
    } 
    
    public function otp()
    {      
        $baseUrl = URL::to('/');

        return view('regularUser.templateOTP', [
            'pageType' => 'withHeader', 
            'baseUrl' => $baseUrl,
        ]);
    }
    public function otpLogin(Request $request)
    {
      
            try
            {
              $client =  new \GuzzleHttp\Client();
              $response = $client->request('POST', "https://rest-portal.promotexter.com/twofa/verify?apiKey=36d760d5388b3d807fcc5ac28231c850&apiSecret=36d5ce1f82af72334250ee2aabcc4b6a&id={$request->input('tid')}&code={$request->input('otp')}",
              [
                  'headers' => [
                      'Content-Type' => 'application/x-www-form-urlencoded',
                  ],

              ]);
              $response = json_decode($response->getBody()->getContents(), true);
              $otpResponse = $response["status"];

              if($otpResponse=="ok")
              {
                $mobileNumber = $request->input('mobileNumber'); 

                $customer = Customer::where('mobileNumber', $mobileNumber)->first();

                if ($customer) {
                    // Update the isLoggedIn column
                    $customer->update(['isLoggedIn' => 1]);

                    $updatedIsLoggedInValue = $customer->isLoggedIn;
                    $updatedMobileNumber = $customer->mobileNumber;

                    session(['mobileNumber' => $updatedMobileNumber, 'isLoggedIn' =>  $updatedIsLoggedInValue]);
                }
                return redirect($request->baseUrl);
              }

            }
            catch (\GuzzleHttp\Exception\ClientException $e)
            {
                    // GuzzleHttp exception occurred
                    $response = json_decode($e->getResponse()->getBody()->getContents(), true);
                    $errorMessage = $response['message'];
            
                    Session::flash('error', $errorMessage);

                    return redirect()->back()->with(['tid' => $request->tid, 'mobileNumber' => $request->mobileNumber]);
            }
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

}
