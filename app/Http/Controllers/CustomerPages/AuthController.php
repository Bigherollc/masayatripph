<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SetPassword;
use App\Models\User;
use App\Models\UserType;
use App\Services\OtpServices;
use GuzzleHttp\Exception\ClientException;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Modules\EmailTemplates\Events\UserRegistered;
use Modules\Membership\Models\MembershipUser;

class AuthController extends Controller
{
    public function register(Request $request)
    {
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
            'mobileNumber' => $request->input('mobileNumber'),
            'email' => $request->input('email'),
            'countryCode' => $request->input('countryCode'),
            'password' => bcrypt($request->input('password')),
            'userTypeId' => $customerId,
            'status' => 1,
        ]);
        $user->save();

        $customer = new Customer([
            'userId' => $user->id,
            'city' => $request->input('city'),
            'country' => $request->input('country'),
            'birthday' => $request->input('birthday'),
        ]);
        $customer->save();

        $setPassword = new SetPassword([
            'userId' => $user->id,
            'token' => $token,
            'status' => 0,
        ]);
        $setPassword->save();

        MembershipUser::create([
            'user_id' => $user->id,
            'plan_id' => 1
        ]);
        event(new UserRegistered($user));
        Auth::login($user);

        return redirect('/');


//        try {
//            $client = new \GuzzleHttp\Client;
//            $mobileNo = $request->input('countryCode').$request->input('mobileNumber');
//            $response = $client->request('POST', config('app.url').'/api/public/register', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'No Auth',
//                ],
//                'json' => [
//                    'firstName' => $request->input('firstName'),
//                    'lastName' => $request->input('lastName'),
//                    'city' => $request->input('city'),
//                    'country' => $request->input('country'),
//                    'mobileNumber' => $mobileNo,
//                    'birthday' => $request->input('birthday'),
//                    'email' => $request->input('email'),
//                    'password' => $request->input('password'),
//                    'countryCode' => $request->input('code'),
//                    'password_confirmation' => $request->input('password_confirmation'),
//                ],
//            ]);
//
//            $response = json_decode($response->getBody()->getContents(), true);
//            if ($response['message'] == 'User Registered!') {
//                return $this->login($request);
//            } else {
//                return redirect()->back()->withInput()->with([
//                    'response' => $response,
//                    'pageType' => 'withHeader',
//                ]);
//            }
//
//        } catch (ClientException $e) {
//            throw new \Exception($e->getMessage());
//        }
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
                    $emailBody = [
                        'subject' => 'Login with Masaya Trip - OTP',
                        'body' => 'To continue logging in to Masaya Trip, kindly use the following PIN:',
                    ];
                    $otpServices->generateOTP($user->id, $emailBody);
                    $userId = Crypt::encryptString($user->id);
                    Session::put('successRedirectUrl', url()->previous());

                    return redirect('/otp/'.$userId);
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
}
