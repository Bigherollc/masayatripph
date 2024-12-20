<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRole;
use App\Models\SetPassword;
use App\Http\Requests\HotelAttendeeRequest;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class HotelAttendeeController extends Controller
{
    public function fetchAllHotelAttendee()
    {
        try {
           
            $users = UserRole::with('user')->with('hotel')->where('roleId', '3')->get();
            
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelAttendeeByHotel($id)
    {
        try {
           
            $users = UserRole::with('user')->with('hotel')->where('roleId', '3')->where('hotelId', $id)->get();
            
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeHotelAttendee(HotelAttendeeRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
            $token = Str::random(60);

            $user = new User([
                'firstName' => $request->post('firstName'),
                'lastName' => $request->post('lastName'),
                'mobileNumber' => $request->post('mobileNumber'),
                'email' => $request->post('email'),
                'password' => bcrypt($generatedPassword),
                'status' => 1,
            ]);
            $user->save();

            $userRole = new UserRole([
                'userId' => $user->id,
                'roleId' => 3,
                'hotelId' => $request->post('hotel'),
            ]);
            $userRole->save();

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
        
            return response()->json(['message' => 'User Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function fetchHotelAttendee(Request $request, $id)
    {
        try {
            // $user = User::with('userRole')->find($id);
            $user = UserRole::with('user')->with('hotel')->where('userId', $id)->first();

            return response()->json($user,200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotelAttendee(HotelAttendeeRequest $request)
    {
        try {

            $user = User::find($request->post('id'));
            $user->firstName = $request->post('firstName');
            $user->lastName = $request->post('lastName');
            $user->email = $request->post('email');
            $user->mobileNumber = $request->post('mobileNumber');
            $user->save();
          
            $userRole = UserRole::where('userId',$request->post('id'))->first();
            $userRole->hotelId = $request->post('hotel');
            $userRole->save();
           
            return response()->json(['message' => 'User Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
