<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SetPassword;
use App\Models\CustomerSetPassword;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;


class SetPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request,$token)
    {
        $checkIfValidToken = SetPassword::where('token',$token)->where('status',0)->count();
        return view('auth.set-password', ['request' => $request, 'checkIfValidToken' => $checkIfValidToken]);
    }

    public function createCustomer(Request $request,$token)
    {
        $checkIfValidToken = CustomerSetPassword::where('token',$token)->where('status',0)->count();
        return view('auth.customer-set-password', ['request' => $request, 'checkIfValidToken' => $checkIfValidToken]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $updateSetPassword =  SetPassword::where('token',$request->token)->first();
        $updateSetPassword->status = 1;
        $updateSetPassword->save();

        $updateUser = User::with('userRole.hotel')->where('id', $updateSetPassword->userId)->first();
        $updateUser->password = bcrypt($request->password);
        $updateUser->save();

        // return redirect()->route('adminLogin');
        // if($updateUser->userRole[0]->roleId != 1)
        // {
        //     return redirect()->route('hotelAdminLogin', ['hotel' => $updateUser->userRole[0]->hotel->subdomain]);
        // }
        // else
        // {
            return redirect()->route('adminLogin');
        // }
    }

    public function storeCustomer(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $updateSetPassword =  CustomerSetPassword::where('token',$request->token)->first();
        $updateSetPassword->status = 1;
        $updateSetPassword->save();

        $updateUser = Customer::where('id', $updateSetPassword->userId)->first();
        $updateUser->password = bcrypt($request->password);
        $updateUser->save();

        return redirect()->route('home');
    }
}
