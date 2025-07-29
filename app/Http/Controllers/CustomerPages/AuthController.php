<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SetPassword;
use App\Models\User;
use App\Models\UserType;
use App\Models\GeneralSetting;
use App\Services\OtpServices;
use GuzzleHttp\Exception\ClientException;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Modules\EmailTemplates\Events\UserRegistered;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\Membership\Models\MembershipUser;
use Illuminate\Support\Facades\Http;
class AuthController extends Controller
{
    public function register(Request $request)
    {

        $response = Http::asForm()->post(config('services.recaptcha.url'), [
            'secret' => config('services.recaptcha.secret'),
            'response' => $request->input('recaptcha_token'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();
        logger()->info('reCAPTCHA request:', [
            'status' => $request->all(),
        ]);

        logger()->info('reCAPTCHA verification result:', [
            'success' => $result
        ]);

        if (!($result['success'] ?? false) || ($result['score'] ?? 0) < 0.5) {
            return back()->withErrors(['recaptcha_token' => 'reCAPTCHA verification failed.'])->withInput();
        }

        $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|confirmed',
            'birthday' => 'required',
        ]);
        $customerId = UserType::customer();
        $token = Str::random(60);

        $user = new User([
            'firstName' => $request->input('firstName'),
            'lastName' => $request->input('lastName'),
            'mobileNumber' => $request->input('SMS'),
            'email' => $request->input('email'),
            'countryCode' => $request->input('SMS__COUNTRY_CODE'),
            'password' => bcrypt($request->input('password')),
            'userTypeId' => $customerId,
            'status' => 1,
            'membership_number' => $request->has('is_member') ? $this->generateUniqueMembershipNumber() : ''
        ]);
        $user->save();

        $setPassword = new SetPassword([
            'userId' => $user->id,
            'token' => $token,
            'status' => 0,
        ]);
        $setPassword->save();

        if ($request->has('is_member')) {
            $customer = new Customer([
                'userId' => $user->id,
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'birthday' => $request->input('birthday'),
            ]);
            $customer->save();

            $masayaSetting = MasayaPointsSetting::first();

            if($masayaSetting) {
                $user->masayaPoints()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'total_points' => $masayaSetting->signup_reward,
                        'available_points' => $masayaSetting->signup_reward
                    ]                    
                );
            }

            MembershipUser::create([
                'user_id' => $user->id,
                'plan_id' => $request->input('plan_id')
            ]);
        }   
        event(new UserRegistered($user));
        Auth::login($user);

        return redirect('/');
    }

    public function login(Request $request)
    {
        try {
            $otpServices = new OtpServices;
            $this->validate($request, [
                'email' => 'required',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();
            if ($user) {
                if (Hash::check($request->password, $user->password)) {
                    $generalSetting = GeneralSetting::where('category', 'site_settings')->first();
                    $otp = isset($generalSetting?->payload['otp']) && $generalSetting?->payload['otp'] == "0" ? 0 : 1;
                    
                    if($otp == 0){
                        Auth::login($user);
                        if (Auth::user()->isSuperAdmin()) {
                            return redirect('dashboard');
                        } elseif (Auth::user()->isDiningAdmin()) {
                            return redirect('dining/partner');
                        } else {
                            return redirect('/');
                        }
                    }
                    
                    if($user->otp == 1) {
                        $emailBody = [
                            'subject' => 'Login with Masaya Trip - OTP',
                            'body' => 'To continue logging in to Masaya Trip, kindly use the following PIN:',
                        ];
                        $otpServices->generateOTP($user->id, $emailBody);
                        $userId = Crypt::encryptString($user->id);
                        Session::put('successRedirectUrl', url()->previous());

                        return redirect('/otp/'.$userId);
                    }
                    Auth::login($user);
                    if (Auth::user()->isSuperAdmin()) {
                        return redirect('dashboard');
                    } elseif (Auth::user()->isDiningAdmin()) {
                        return redirect('dining/partner');
                    } else {
                        return redirect('/');
                    }
                } else {
                    $response = ['message' => 'Error', 'errors' => [['Incorrect password.']]];

                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
            }

            // $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'email';
            // if(auth()->attempt(array($fieldType => $request['email'], 'password' => $request['password'])))
            // {

            // }
            else {
                $response = ['message' => 'Error', 'errors' => [['Incorrect email or password.']]];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function otp(Request $request, $id)
    {
        try {
            $successRedirectUrl = Session::get('successRedirectUrl') == null ? env('APP_URL') : Session::get('successRedirectUrl');

            return view('customer.otp', ['id' => $id, 'successRedirectUrl' => $successRedirectUrl]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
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

            return back()->with(['successRedirectUrl' => $request->input('successRedirectUrl')]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function otpLogin(Request $request, OtpServices $otpServices, $id)
    {
        try {
            $id = Crypt::decryptString($id);
            $user = User::find($id);
            $otpLogin = $otpServices->otpLogin($request->input('otp'), $id);
            if ($otpLogin == 'OK') {
                Auth::login($user);

                if (Auth::user()->isDiningAdmin()) {
                    return redirect('/dining/partner');
                };

                return redirect($request->input('successRedirectUrl'));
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

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function generateUniqueMembershipNumber()
    {
        do {
            $number = random_int(1000000000, 9999999999);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }
}
