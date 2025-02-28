<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserTypeRequest;
use App\Models\ActionHistory;
use App\Models\UserType;
use Illuminate\Http\Request;

class UserTypeController extends Controller
{
    public function fetchAllUserTypes()
    {
        try {
            $userTypes = UserType::get();

            return response()->json(['message' => 'Fetched All User Types.', 'userTypes' => $userTypes], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeUserType(UserTypeRequest $request)
    {
        try {
            $userType = new UserType([
                'type' => $request->input('type'),
            ]);

            $userType->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add User Type',
                'description' => 'Added '.$request->input('type').'  in User Types',
            ]);

            return response()->json(['message' => 'User Type Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateUserType(UserTypeRequest $request)
    {
        try {
            $userType = UserType::find($request->input('id'));
            $userType->type = $request->input('type');
            $userType->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update User Type',
                'description' => 'Updated '.$request->input('type').'  in User Types',
            ]);

            return response()->json(['message' => 'User Type Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteUserType(Request $request, $id)
    {
        try {
            $userType = UserType::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add User Type',
                'description' => 'Added '.$userType->type.'  in User Types',
            ]);

            $userType->delete();

            return response()->json(['message' => 'User Type Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelUserType()
    {
        try {
            $superAdmin = UserType::superAdmin();
            $customer = UserType::customer();
            $userTypes = UserType::where('id', '!=', $superAdmin)->where('id', '!=', $customer)->with('userPermission')->get();

            return response()->json(['userTypes' => $userTypes], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getDiningUserType()
    {
        try {
            $diningAdmin = UserType::diningAdmin();
            $userTypes = UserType::where('id', $diningAdmin)->with('userPermission')->get();

            return response()->json(['userTypes' => $userTypes], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
