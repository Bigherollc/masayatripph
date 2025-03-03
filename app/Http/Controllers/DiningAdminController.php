<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiningAdminRequest;
use App\Models\SetPassword;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiningAdminController extends Controller
{
    public function fetchAllDiningAdmin(Request $request)
    {
        try {

            $users = User::where('userTypeId', 4)->get();

            return response()->json(['message' => 'success', 'users' => $users], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchDiningAdminByResto($id)
    {
        try {

            $users = UserRole::with('user')->with('restaurant')->where('roleId', '4')->where('restaurantId', $id)->get();

            return response()->json(['message' => 'success', 'users' => $users], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeDiningAdmin(DiningAdminRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
            $token = Str::random(60);

            $user = new User([
                'firstName' => $request->input('firstName'),
                'lastName' => $request->input('lastName'),
                'mobileNumber' => $request->input('mobileNumber'),
                'email' => $request->input('email'),
                'password' => bcrypt($generatedPassword),
                'status' => 1,
            ]);
            $user->save();

            $userRole = new UserRole([
                'userId' => $user->id,
                'roleId' => 4,
                'hotelId' => $request->input('restaurant'),
            ]);
            $userRole->save();

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            $user->notify(new WelcomeEmailNotification($user, $token, $generatedPassword));

            return response()->json(['message' => 'User Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateDiningAdmin(DiningAdminRequest $request)
    {
        try {

            $user = User::find($request->input('id'));
            $user->firstName = $request->input('firstName');
            $user->lastName = $request->input('lastName');
            $user->email = $request->input('email');
            $user->mobileNumber = $request->input('mobileNumber');
            $user->save();

            $userRole = UserRole::where('userId', $request->input('id'))->first();
            $userRole->hotelId = $request->input('restaurant');
            $userRole->save();

            return response()->json(['message' => 'User Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
