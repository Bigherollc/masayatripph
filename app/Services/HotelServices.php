<?php
namespace App\Services;
use App\Http\Requests\CancellationPolicyRequest;
use App\Http\Requests\HotelContactPersonRequest;
use App\Http\Requests\TermsAndConditionsRequest;
use App\Models\ActionHistory;
use App\Models\CancellationPolicy;
use App\Models\HotelContactPerson;
use App\Models\HotelUser;
use App\Models\SetPassword;
use App\Models\TermsAndConditions;
use App\Models\User;
use App\Models\UserType;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Support\Facades\DB;
use Str;

class HotelServices {
 
    public function storeContact(HotelContactPersonRequest $request, $hotelId)
    {
        try {
            DB::beginTransaction();
            $ctr = 0;
            foreach($request->post('contactPeople') as $contact)
            {
                $hotelContactChecker = HotelContactPerson::where('email', $contact['email'])->first();
                $checker = User::where('email', $contact['email'])->first();
                // if($hotelContactChecker != null)
                // {
                //     return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => ['A contact person email: '.$contact['email'].' has already been taken.']]]);
                // }

                if($checker != null && $contact['userTypeId'] != 0)
                {
                    if($checker->userTypeId == UserType::customer())
                    {
                        return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => [$contact['email'].' is a Member Email. Please use different email.']]]);
                    }

                    $hotelUser = HotelUser::where('userId', $checker->id)->first();
                    if ($hotelUser != null && $hotelUser->hotelId != $hotelId) 
                    {
                        return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => ['A contact person email: '.$contact['email'].' is registered to a different hotel. This can only be used as a contact person not an admin account.']]]);
                    }
                }

                $generatedPassword = Str::random(8);
                $token = Str::random(60);
                $contactPerson = new HotelContactPerson([
                    'hotelId' => $hotelId,
                    'firstName' => $contact['firstName'],
                    'lastName' => $contact['lastName'],
                    'email' => $contact['email'],
                    'contactNumber' => $contact['contactNumber'],
                    'designation' => $contact['designation'],
                ]);
                $contactPerson->save();

                if ($contact['userTypeId'] != 0) 
                {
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
        
                    if($request->post('userTypeId') != 3)
                    {
                        $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
                    }
    
                    $hotelUser = new HotelUser([
                        "hotelId"=> $hotelId,
                        "userId"=> $user->id,
                        "designation"=>  $contact['designation'],
                    ]);
        
                    $hotelUser->save();
                }
            $ctr++;
            }

            DB::commit();
            return "OK";
            // return response()->json(['message' => 'Hotel Created!', 'api' => 'store'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function updateContactPerson(HotelContactPersonRequest $request, $hotelId)
    {
        try {
            DB::beginTransaction();
            $ctr = 0;
            foreach($request->post('contactPeople') as $contact)
            {
                $hotelContactChecker = HotelContactPerson::where('email', $contact['email'])->first();
                $checker = User::where('email', $contact['email'])->first();

                // Validations
                // if($hotelContactChecker != null)
                // {
                //     if($contact['id']>=1 && $contact['id'] != $hotelContactChecker->id)
                //     {
                //         return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => ['A contact person email: '.$contact['email'].' has already been taken.']]]);
                //     }
                //     else if($contact['id']==null)
                //     {
                //         return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => ['A contact person email: '.$contact['email'].' has already been taken.']]]);
                //     }
                // }

                // Validation first if the hotel contact person is set to be an admin
                if ($contact['userTypeId'] != 0) {
                    if($checker != null)
                    {
                        if($checker->userTypeId == UserType::customer())
                        {
                            return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => [$contact['email'].' is a Member Email. Please use different email.']]]);
                        }
                        
                        $hotelUser = HotelUser::where('userId', $checker->id)->first();
                        if ($hotelUser != null && $hotelUser->hotelId != $hotelId) 
                        {
                            return response()->json(['message' => 'Error', 'errors' => ['contactPeople.'.$ctr.'.email' => ['A contact person email: '.$contact['email'].' is registered to a different hotel. This can only be used as a contact person not an admin account.']]]);
                        }
                    }
                }

                // Update only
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

                // Add
                else
                {
                    $contactPerson = new HotelContactPerson([
                        'hotelId' => $hotelId,
                        'firstName' => $contact['firstName'],
                        'lastName' => $contact['lastName'],
                        'email' => $contact['email'],
                        'contactNumber' => $contact['contactNumber'],
                        'designation' => $contact['designation'],
                    ]);
                    $contactPerson->save();
                }

                // If does not fail in validation, update or add to users table
                if ($contact['userTypeId'] != 0) {
                    if($checker != null)
                    {
                        $checker->firstName = $contact['firstName'];
                        $checker->lastName = $contact['lastName'];
                        $checker->email = $contact['email'];
                        $checker->mobileNumber = $contact['contactNumber'];
                        $checker->userTypeId = $contact['userTypeId'];
                        $checker->status = 1;
                        $checker->save();

                        $hotelUser = HotelUser::where('userId', $checker->id)->first();
                        if($hotelUser!=null)
                        {
                            $hotelUser->designation = $contact['designation'];
                            $hotelUser->save();
                        }
                        else
                        {
                            $hotelUser = new HotelUser([
                                "hotelId"=> $hotelId,
                                "userId"=> $user->id,
                                "designation"=>  $contact['designation'],
                            ]);
                
                            $hotelUser->save();
                        }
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
            
                        if($request->post('userTypeId') != 3)
                        {
                            $user->notify(new WelcomeEmailNotification($user,$token,$generatedPassword));
                        }
        
                        $hotelUser = new HotelUser([
                            "hotelId"=> $hotelId,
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
                        if($hotelUser != null)
                        {
                            $hotelUser->designation = $contact['designation'];
                            $hotelUser->save();
                        }
                    }
                }

                $ctr++;
            }

            DB::commit();

            return 'OK';
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveCancellationPolicy(CancellationPolicyRequest $request, $hotelId)
    {
        try {
            DB::beginTransaction();
            $cancellationPolicy = CancellationPolicy::where('hotelId', $hotelId)->first();
            if($cancellationPolicy != null)
            {
                $cancellationPolicy->hotelId = $hotelId;
                $cancellationPolicy->daysToCancel = $request->post('daysToCancel');
                $cancellationPolicy->isWithCancellationFee = $request->post('isWithCancellationFee');
                $cancellationPolicy->cancellationFee = $request->post('cancellationFee');
                $cancellationPolicy->isRefundable = $request->post('isRefundable');
                $cancellationPolicy->refund = $request->post('refund');
                $cancellationPolicy->policy = $request->post('policy');
                $cancellationPolicy->save();

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Update Cancellation Policy",
                    'description' => "Updated Terms and Conditions",
                ]);
                $message = "Cancellation Policy Created!";
            }
            else
            {
                CancellationPolicy::create([
                    'hotelId' => $hotelId,
                    'daysToCancel' => $request->post('daysToCancel'),
                    'isWithCancellationFee' => $request->post('isWithCancellationFee'),
                    'cancellationFee' => $request->post('cancellationFee'),
                    'isRefundable' => $request->post('isRefundable'),
                    'refund' => $request->post('refund'),
                    'policy' => $request->post('policy'),
                ]);

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Add Cancellation Policy",
                    'description' => "Added Cancellation Policy",
                ]);
                $message = "Cancellation Policy Created!";
            }
            DB::commit();

            return 'OK';
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveTermsAndConditions(TermsAndConditionsRequest $request, $hotelId)
    {
        try {
            DB::beginTransaction();
            $termsAndConditions = TermsAndConditions::where('hotelId', $hotelId)->first();
            if($termsAndConditions != null)
            {
                $termsAndConditions->hotelId = $hotelId;
                $termsAndConditions->title = $request->post('title');
                $termsAndConditions->termsAndConditions = $request->post('termsAndConditions');
                $termsAndConditions->status = 1;
                $termsAndConditions->save();

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Update Terms and Conditions",
                    'description' => "Updated Terms and Conditions",
                ]);
                $message = "General Terms and Conditions Updated!";
            }
            else
            {
                TermsAndConditions::create([
                    'hotelId' => $hotelId,
                    'title' => $request->post('title'),
                    'termsAndConditions' => $request->post('termsAndConditions'),
                    'status' => 1
                ]);

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Add Terms and Conditions",
                    'description' => "Added Terms and Conditions",
                ]);
                $message = "General Terms and Conditions Created!";
            }
            DB::commit();

            // return response()->json(['message' => $message],200);
            
            return 'OK';
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
?>