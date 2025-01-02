<?php

namespace App\Http\Controllers;

use App\Http\Requests\HotelContactPersonRequest;
use App\Models\HotelContactPerson;
use App\Models\HotelUser;
use App\Models\SetPassword;
use App\Models\User;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Str;

class HotelContactPersonController extends Controller
{
    public function storeContact(HotelContactPersonRequest $request)
    {
        try {
            DB::beginTransaction();
            foreach($request->input('contactPeople') as $contact)
            {
                $generatedPassword = Str::random(8);
                $token = Str::random(60);
                $contactPerson = new HotelContactPerson([
                    'hotelId' => $request->input('hotelId'),
                    'firstName' => $contact['firstName'],
                    'lastName' => $contact['lastName'],
                    'email' => $contact['email'],
                    'contactNumber' => $contact['contactNumber'],
                    'designation' => $contact['designation'],
                ]);
                $contactPerson->save();

                if ($contact['userTypeId'] != 0) {
                    $user = new User([
                        'firstName' => $contact['firstName'],
                        'lastName' => $contact['lastName'],
                        'email' => $contact['email'],
                        'mobileNumber' => $contact['contactNumber'],
                        'password' => bcrypt($generatedPassword),
                        'userTypeId' => $contact['userTypeId'],
                        'status' => 1
                    ]);
                    $user->save();
    
                    $setPassword = new SetPassword([
                        'userId' => $user->id,
                        'token' => $token,
                        'status' => 0,
                    ]);
                    $setPassword->save();
        
                    if($request->input('userTypeId') != 3)
                    {
                        $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
                    }
    
                    $hotelUser = new HotelUser([
                        "hotelId"=> $request->input("hotelId"),
                        "userId"=> $user->id,
                        "designation"=>  $contact['designation'],
                    ]);
        
                    $hotelUser->save();
                }
    
            }

            DB::commit();
            return response()->json(['message' => 'Hotel Created!', 'api' => 'store'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteContact($id)
    {
        try {
            $contactPerson = HotelContactPerson::find($id);
            $user = User::where('email', $contactPerson->email)->first();
            if($user != null)
            {
                $user->status = 0;
                $user->save();

                // $hotelUser = HotelUser::where('userId', $user->id)->first();
                // if($hotelUser!=null)
                // {
                //     $hotelUser->delete();
                // }
            }

            $contactPerson->delete();
            return response()->json(['message' => 'Hotel Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateContact(Request $request)
    {
        try {
            foreach($request->input('contactPeople') as $contact)
            {
                if($contact['id']>=1)
                {
                    $contactPerson = HotelContactPerson::find($contact['id']);
                    $contactPerson->firstName = $contact['firstName'];
                    $contactPerson->lastName = $contact['lastName'];
                    $contactPerson->designation = $contact['designation'];
                    $contactPerson->contactNumber = $contact['contactNumber'];
                    $contactPerson->email = $contact['email'];
                    $contactPerson->save();
                }
                else
                {
                    $contactPerson = new HotelContactPerson([
                        'hotelId' => $request->input('hotelId'),
                        'firstName' => $contact['firstName'],
                        'lastName' => $contact['lastName'],
                        'email' => $contact['email'],
                        'contactNumber' => $contact['contactNumber'],
                        'designation' => $contact['designation'],
                    ]);
                    $contactPerson->save();
                }

                $checker = User::where('email', $contact['email'])->first();
                if ($contact['userTypeId'] != 0) {
                    if($checker != null)
                    {
                        // update
                        $checker->firstName = $contact['firstName'];
                        $checker->lastName = $contact['lastName'];
                        $checker->email = $contact['email'];
                        $checker->mobileNumber = $contact['contactNumber'];
                        $checker->userTypeId = $contact['userTypeId'];
                        $checker->status = 1;
                        $checker->save();

                        $hotelUser = HotelUser::where('userId', $checker->id)->first();
                        $hotelUser->designation = $contact['designation'];
                        $hotelUser->save();
                    }
                    else
                    {
                        $generatedPassword = Str::random(8);
                        $token = Str::random(60);
                        $user = new User([
                            'firstName' => $contact['firstName'],
                            'lastName' => $contact['lastName'],
                            'email' => $contact['email'],
                            'mobileNumber' => $contact['contactNumber'],
                            'password' => bcrypt($generatedPassword),
                            'userTypeId' => $contact['userTypeId'],
                            'status' => 1
                        ]);
                        $user->save();
        
                        $setPassword = new SetPassword([
                            'userId' => $user->id,
                            'token' => $token,
                            'status' => 0,
                        ]);
                        $setPassword->save();
            
                        if($request->input('userTypeId') != 3)
                        {
                            $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
                        }
        
                        $hotelUser = new HotelUser([
                            "hotelId"=> $request->input("hotelId"),
                            "userId"=> $user->id,
                            "designation"=>  $contact['designation'],
                        ]);
            
                        $hotelUser->save();
                    }
                    
                }
                else
                {
                    if($checker != null)
                    {
                        $checker->status = 0;
                        $checker->save();

                        $hotelUser = HotelUser::where('userId', $checker->id)->first();
                        $hotelUser->designation = $contact['designation'];
                        $hotelUser->save();
                    }
                }
            }

            return response()->json(['message' => 'Hotel Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
