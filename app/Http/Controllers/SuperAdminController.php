<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserRole;
use App\Models\SetPassword;
use App\Http\Requests\SuperAdminRequest;
use App\Models\ActionHistory;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use Carbon\Carbon;

class SuperAdminController extends Controller
{

    public function fetchAllSuperAdmin(Request $request)
    {
        try {
           
            $users = User::with('userType')->where('userTypeId', 1)->get();
            
           return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

     public function storeSuperAdmin(SuperAdminRequest $request)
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
                'userTypeId' => $request->input('userTypeId'),
            ]);
            $user->save();

            $userRole = new UserRole([
                'userId' => $user->id,
                'roleId' => 1,
            ]);
            $userRole->save();

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Super Admin",
                'description' => "Add " . $request->input('firstname') . " " . $request->input('lastName') . " in User as Super Admin",
            ]);

            $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));

            return response()->json(['message' => 'User Created!'],200);
        }
        catch (\Exception $e) {
           
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}