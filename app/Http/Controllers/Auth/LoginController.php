<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserType;
use App\Models\GeneralSetting;
use App\Services\OtpServices;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function sendOtp(Request $request)
    {
        $user = User::where('email', $request->email)->with('userType')->first();
        $generalSetting = GeneralSetting::where('category', 'site_settings')->first();
        $otp = isset($generalSetting?->payload['otp']) && $generalSetting?->payload['otp'] == "0" ? 0 : 1;
        if ($otp == 1) {
            if ($user->otp == 0) {
                $otp = 0;
            }
        }
        if ($otp == 1) {
            $otpServices = new OtpServices;
            $this->validate($request, [
                'email' => 'required',
                'password' => 'required',
            ]);

            if ($user) {
                if ($user->status == 0) {
                    return redirect()->route('adminLogin')->with(['error' => 'Access Denied. Please contact your system administrator.'])->withInput();
                }

                if ($user->userTypeId == UserType::customer()) {
                    return redirect()->route('adminLogin')->with(['error' => 'Access Denied'])->withInput();
                }

                if (Hash::check($request->password, $user->password)) {
                    $emailBody = [
                        'subject' => 'Login with Masaya Trip - OTP',
                        'body' => 'To continue logging in to Masaya Trip, kindly use the following PIN:',
                    ];
                    $otpServices->generateOTP($user->id, $emailBody);
                    $userId = Crypt::encryptString($user->id);

                    return redirect('/adminLogin/otp/'.$userId.'?email='.$request->email);
                } else {
                    return redirect()->back()->withInput()->with([
                        'error' => 'Incorrect password.',
                        'pageType' => 'withHeader',
                    ]);
                }
            } else {
                return redirect()->back()->withInput()->with([
                    'error' => 'Incorrect email.',
                    'pageType' => 'withHeader',
                ]);
            }
        } else {
            Auth::login($user);
            if (Auth::user()->isSuperAdmin()) {
                return redirect($this->redirectTo);
            } elseif (Auth::user()->isDiningAdmin()) {
                return redirect()->route('restaurant.management.show');
            } else {
                return redirect()->route('hotel.dashboard', ['id' => Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)]);
            }
        }
    }

    public function login(Request $request)
    {
        $input = $request->all();

        $this->validate($request, [
            'email' => 'required',
            'password' => 'required',
        ]);

        // Logout from other guards before admin login to prevent redirect conflicts
        Auth::guard('web')->logout();
        Auth::guard('partner')->logout();

        if (auth()->guard('admin')->attempt($request->only('email', 'password'))) {
            if (! auth()->guard('admin')->user()->status) {
                $request->session()->flush();

                return redirect()->route('adminLogin')->with(['error' => 'Access Denied. Please contact your system administrator.'])->withInput();
            }

            if (auth()->guard('admin')->user()->hasRole('Super Admin')) {

                return redirect($this->redirectTo);
            }

            if (auth()->guard('admin')->user()->hasRole('Dining Admin')) {

                return redirect()->route('restaurant.management.show');
            }
            
            return redirect()->route('hotel.dashboard', ['id' => Crypt::encryptString(auth()->guard('admin')->user()->hotelDetails?->hotelId)]); 
        }

        return redirect()->route('adminLogin')->with(['error' => 'Invalid Credentials'])->withInput();
    }

    // public function login(Request $request)
    // {
    //     $input = $request->all();

    //     $this->validate($request, [
    //         'email' => 'required',
    //         'password' => 'required',
    //     ]);

    //     $checkUser = User::where('email', $request->email)->with('userType')->first();
    //     $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'email';
    //     if (auth()->attempt([$fieldType => $input['email'], 'password' => $input['password']])) {
    //         if ($checkUser->userTypeId != UserType::customer()) {

    //             // return $checkUser->status;
    //             if ($checkUser->status == 0) {
    //                 $request->session()->flush();

    //                 return redirect()->route('adminLogin')->with(['error' => 'Access Denied. Please contact your system administrator.'])->withInput();
    //             } else {

    //                 if (Auth::user()->isSuperAdmin()) {
    //                     return redirect($this->redirectTo);
    //                 } elseif (Auth::user()->isDiningAdmin()) {
    //                     return redirect()->route('restaurant.management.show');
    //                 } else {
    //                     return redirect()->route('hotel.dashboard', ['id' => Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)]);
    //                 }
    //             }
    //         } else {
    //             return redirect()->route('adminLogin')->with(['error' => 'Access Denied'])->withInput();
    //         }
    //     } else {
    //         return redirect()->route('adminLogin')->with(['error' => 'Invalid Credentials'])->withInput();
    //     }
    // }

    public function otp(Request $request, $id)
    {

        try {
            return view('auth.otp', ['id' => $id, 'email' => $request->email]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function otpLogin(Request $request, $id)
    {
        $otpServices = new OtpServices;
        $id = Crypt::decryptString($id);
        $user = User::find($id);
        $otpLogin = $otpServices->otpLogin($request->input('otp'), $id);

        if ($otpLogin == 'OK') {
            Auth::login($user);
            if (Auth::user()->isSuperAdmin()) {
                return redirect($this->redirectTo);
            } else {
                return redirect()->route('hotel.dashboard', ['id' => Crypt::encryptString(Auth::user()->hotelDetails()->hotelId)]);
            }
        } else {
            return redirect()->back()->withInput()->with([
                'error' => $otpLogin,
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function resendOtp(Request $request, OtpServices $otpServices, $id)
    {
        try {
            $id = Crypt::decryptString($id);
            $emailBody = [
                'subject' => 'Login with Masaya Trip - OTP',
                'body' => 'To continue logging in to Masaya Trip, kindly use the following PIN:',
            ];
            $otpServices->resendOtp($id, $emailBody);

            return back();

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
