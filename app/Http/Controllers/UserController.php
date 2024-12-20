<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerUserRequest;
use App\Models\MemberMasayaPoint;
use App\Models\User;
use App\Models\Customer;
use App\Models\UserRole;
use App\Models\HotelUser;
use App\Models\UserPermission;
use App\Models\SetPassword;
use App\Http\Requests\SuperAdminRequest;
use App\Models\ActionHistory;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Notifications\WelcomeEmailNotification;

class UserController extends Controller
{

    public function fetchAllUser()
    {
        try {
            $users = User::with('customer')->get();
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchUsersByUserType($userTypeId, Request $request)
    {
        try {
            $users = User::with('userType');

            if($userTypeId==1)
            {
                $users = $users->where('userTypeId', 1)->with('userType.userPermission');
            }
            else if($userTypeId==2)
            {
                $users = $users->where('userTypeId', '!=', UserType::superAdmin())->where('userTypeId', '!=', UserType::customer())->with('hotelUser.hotel');
                if(Auth::user()->isHotelAdmin())
                {
                    $hotelId = Auth::user()->hotelDetails()->hotelId;
                    $users = $users->where('userTypeId', '!=', UserType::superAdmin())->where('userTypeId', '!=', UserType::customer())->whereHas('hotelUser.hotel', function($query) use ($hotelId){
                        $query->where('id', $hotelId);
                    });
                }

                if($request->get('hotelId') != null && $request->get('hotelId')> 0)
                {
                    $users = $users->whereHas('hotelUser', function($query) use ($request){
                        $query->where('hotelId', $request->get('hotelId'));
                    });
                }
            }
            else if($userTypeId==3)
            {
                $users = $users->where('userTypeId', 3)->with('customer');
            }
        
            $users = $users->get();
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateUser(Request $request,$id)
    {
        try {
          
            $user = User::find($id);
            $user->status = 0;
            $user->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Deactivate User",
            'description' => "Deactivated " . $user->firstName . " " . $user->lastName . " in Users",
            ]);

            return response()->json(['message' => 'User Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateUser(Request $request,$id)
    {
        try {
          
            $user = User::find($id);
            $user->status = 1;
            $user->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Activate User",
            'description' => "Activated " . $user->firstName . " " . $user->lastName . " in Users",
            ]);

            return response()->json(['message' => 'User Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteUser(Request $request,$id)
    {
        try {
            
            $user = User::find($id);

            $setPassword = SetPassword::where('userId', $id);
            $setPassword->delete();

            if($user->userTypeId==2){
                HotelUser::where('userId', $id)->delete();

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Deactivate User",
                    'description' => "Deactivated " . $user->firstName . " " . $user->lastName . " in Users",
                ]);

                $user->delete();
            }
            else if ($user->userTypeId==3)
            {
                $user->customer()->delete();
            }
            else
            {
                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Deactivate User",
                    'description' => "Deactivated " . $user->firstName . " " . $user->lastName . " in Users",
                ]);
    
                $user->delete();
            }
            return response()->json(['message' => 'User Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchUser(Request $request, $userTypeId, $id)
    {
        try {

            $user = User::with('userType')->where('id', $id);
            if($userTypeId == 2)
            {
                $user = $user->with('hotelUser');
            }
            else if ($userTypeId == 3)
            {       
                $user = $user->with('customer');
            }
            
            $user = $user->first();


            return response()->json($user,200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateUser(SuperAdminRequest $request, $id)
    {
        try {

            $user = User::find($id);
            $user->firstName = $request->post('firstName');
            $user->lastName = $request->post('lastName');
            $user->email = $request->post('email');
            $user->mobileNumber = $request->post('mobileNumber');
            $user->userTypeId = $request->post('userTypeId');
            $user->save();

            if($user->userTypeId == 3)
            {
                $customer = Customer::find($request->post('userId'));
                $customer->city = $request->post('city');
                $customer->country = $request->post('country');
                $customer->birthday = $request->post('birthday');
                $customer->passport = $request->post('passport');
                $customer->save();
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update User",
                'description' => "Updated " . $user->firstName . " " . $user->lastName . " in Users",
            ]);

            return response()->json(['message' => 'User Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeUser(SuperAdminRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
            $token = Str::random(60);
            $status = $request->post('userTypeId') != UserType::superAdmin() && $request->post('userTypeId') != UserType::customer() ? 0 : 1;

            $user = new User([
                'firstName' => $request->post('firstName'),
                'lastName' => $request->post('lastName'),
                'mobileNumber' => $request->post('mobileNumber'),
                'email' => $request->post('email'),
                'password' => bcrypt($generatedPassword),
                'userTypeId' => $request->post('userTypeId'),
                'status' => $status
            ]);
            $user->save();

            if($request->post('userTypeId') == 3) {
                $customer = new Customer([
                    'userId' => $user->id,
                    'city'=> $request->post('city'),
                    'country' => $request->post('country'),
                    'birthday' => $request->post('birthday'),
                    'passport' => $request->post('passport'),
                ]);
                $customer->save();

                MemberMasayaPoint::create([
                    'userId' => $user->id,
                    'masayaPoints' => 0,
                    'redeemed' => 0
                ]);
            }

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add User",
                'description' => "Added " . $request->post('firstName') . " " . $request->post('lastName') . " in Users",
            ]);

            if($request->post('userTypeId') != 3)
            {
                $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
            }

            return response()->json(['message' => 'User Created!', 'id' => $user->id],200);
        }
        catch (\Exception $e) {
           
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllAdminUsers()
    {
        try {
            $customerId = UserType::customer();
            $users = User::where('userTypeId', '!=', $customerId)->get();
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function registerCustomer(CustomerUserRequest $request)
    {
        try {
            $customerId = UserType::customer();
            $token = Str::random(60);

            $user = new User([
                'firstName' => $request->post('firstName'),
                'lastName' => $request->post('lastName'),
                'mobileNumber' => $request->post('mobileNumber'),
                'email' => $request->post('email'),
                'countryCode' => $request->post('countryCode'),
                'password' => bcrypt($request->post('password')),
                'userTypeId' => $customerId,
                'status' => 1
            ]);
            $user->save();

            $customer = new Customer([
                'userId' => $user->id,
                'city'=> $request->post('city'),
                'country' => $request->post('country'),
                'birthday' => $request->post('birthday'),
            ]);
            $customer->save();

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            return response()->json(['message' => 'User Registered!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}