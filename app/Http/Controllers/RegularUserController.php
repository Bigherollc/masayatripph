<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;
use App\Notifications\WelcomeCustomerEmailNotification;
use App\Models\Customer;
use App\Models\CustomerSetPassword;
use Illuminate\Support\Str;

class RegularUserController extends Controller
{
    public function storeCustomer(CustomerRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
     
            $user = new Customer([
                'mobileNumber' => $request->input('mobileNumber'),
                'password' => bcrypt($generatedPassword),
                'hotelId' => $request->input('hotelId'),
                'status' => 1,
            ]);
            $user->save();
        
            return response()->json(['message' => 'Customer Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
