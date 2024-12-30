<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordRequest;
use App\Models\MemberMasayaPoint;
use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;
use App\Models\ActionHistory;
use App\Notifications\WelcomeCustomerEmailNotification;
use App\Models\User;
use App\Models\Customer;
use App\Models\CustomerSetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function fetchAllCustomer()
    {
        try {
           
            // $users = Customer::with('hotel')->get();
            $users = User::where('userTypeId', 3)->get();
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelCustomer($id)
    {
        try {
           
            $users = Customer::with('hotel')->where('hotelId', $id)->get();
            return response()->json(['message' => 'success', 'users' => $users],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeCustomer(CustomerRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
            $token = Str::random(60);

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

    public function fetchCustomer($id)
    {
        try {
           
            $customer = Customer::with('user')->where('id', $id)->firstOrFail();
            return response()->json(['message' => 'success', 'customer' => $customer],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateCustomer(CustomerRequest $request)
    {
        try {
            $customer = Customer::find($request->input('id'));
            $customer->mobileNumber = $request->input('mobileNumber');
            $customer->hotelId = $request->input('hotelId');
            $customer->save();

            return response()->json(['message' => 'Customer Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivate($id)
    {
        try {
            $customer = Customer::find($id);
            $customer->status = 0;
            $customer->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Deactivate User",
                'description' => "Deactivated " . $customer->userId . " in Users",
            ]);

            return response()->json(['message' => 'User Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activate($id)
    {
        try {
            $customer = Customer::find($id);
            $customer->status = 1;
            $customer->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Activate User",
                'description' => "Activated " . $customer->userId . " in User",
            ]);

            return response()->json(['message' => 'User Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            $customer = Customer::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Customer",
                'description' => "Deactivated " . $customer->userId . " in Customers",
            ]);

            $customer->delete();

            return response()->json(['message' => 'User Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewCustomer()
    {
        try {
            $customerTotalCount = Customer::count();
            $customerNewCount = Customer::where('created_at','>=',date('Y-m-d 00:00:00'))
                ->where('created_at','<=',date('Y-m-d 23:59:59'))->count();
            
            $customerMonthlyTotalCount = [];
            $customerMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for($i = 1; $i<=$currentMonth; $i++) {
                $indexPadded = sprintf("%02d", $i);
                $customerMonthlyNewCount[$i-1] = Customer::whereYear('created_at',date('Y'))->whereMonth('created_at',$indexPadded)->count();
                $customerMonthlyTotalCount[$i-1] = Customer::where('created_at','<=',date('Y-' .$indexPadded. '-t'))->count();
                $months[$i-1] = date("M", mktime(0, 0, 0, $indexPadded, 10));;
            }

            return response()->json([
                'message' => 'success', 
                'customerTotalCount' => $customerTotalCount,
                'customerNewCount' => $customerNewCount,
                'customerMonthlyTotalCount' => $customerMonthlyTotalCount,
                'customerMonthlyNewCount' => $customerMonthlyNewCount,
                'months' => $months,
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function profile($id)
    {
        try {
            $profile = User::with('customer')->with('masayaPoints')->find($id);

            return response()->json(['message' => 'success', 'profile' => $profile], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateProfile(CustomerRequest $request, $id)
    {
        try {
            $profile = User::find($id);
            $profile->firstName = $request->input('firstName');
            $profile->lastName = $request->input('lastName');
            $profile->email = $request->input('email');
            $profile->mobileNumber = $request->input('mobileNumber');
            $profile->save();

            $customer = Customer::where('userId', $id)->first();
            $customer->city = $request->input('city');
            $customer->country = $request->input('country');
            $customer->passport = $request->input('passport');
            $customer->birthday = $request->input('birthday');
            $customer->save();

            return response()->json(['message' => 'Profile Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateCustomerMasayaPoints($id, Request $request)
    {
        try {
            $masayaPoints = MemberMasayaPoint::where('userId', $id)->first();
            if($masayaPoints != null)
            {
                $masayaPoints->masayaPoints += $request->input('masayaPoints');
                $masayaPoints->save();
            }
            else
            {
                MemberMasayaPoint::create([
                    'userId' => $id,
                    'masayaPoints' => $request->input('masayaPoints'),
                    'redeemed' => 0
                ]);
            }
            return response()->json(['message' => 'Masaya Points Saved!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function redeemCustomerMasayaPoints($id, Request $request)
    {
        try {
            $masayaPoints = MemberMasayaPoint::where('userId', $id)->first();
            if($masayaPoints != null)
            {
                if($masayaPoints->masayaPoints >= $request->input('masayaPoints'))
                {
                    $masayaPoints->masayaPoints -= $request->input('masayaPoints');
                    $masayaPoints->redeemed += $request->input('masayaPoints');
                    $masayaPoints->save();
                }
                else
                {
                    return response()->json(['success' => false, 'message' => 'You do not have enough masaya points to redeem.'], 404);
                }
            }
            else
            {
                return response()->json(['success' => false, 'message' => 'You do not have enough masaya points to redeem.'], 404);
            }
            return response()->json(['message' => 'Masaya Points Saved!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function changePassword(PasswordRequest $request, $id)
    {
        try {
            $profile = User::find($id);
            
            if(Hash::check($request->input('oldPassword'), $profile->password))
            {
                $profile->password = bcrypt($request->input('password'));
                $profile->save();
                return response()->json(['message' => 'Password Changed!'], 200);
            }
            else
            {
                return response()->json(['message' => 'Validation Error', 'errors' => ['oldPassword' => ['Old Password does not match.']]], 200);
            }
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
