<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Http\Requests\UserPermissionRequest;
use App\Models\ActionHistory;
use App\Models\UserType;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class UserPermissionController extends Controller
{
    public function fetchAllUserPermission()
    {
        try {
            // $userPermissions = UserPermission::get();
            $userPermissions = UserPermission::with('userType')->get();

            return response()->json(['message' => 'Fetched All User Permission.', 'userPermissions' => $userPermissions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeUserPermission(UserPermissionRequest $request)
    {
        try {
            $checker = UserPermission::where('userTypeId', $request->userTypeId)->first();
            if($checker){
                return response()->json(['message' => 'Error', 'errors' => [['User Type has already been taken.']]]);
            }

            $userPermissions = new UserPermission([
                'userTypeId' => $request->post('userTypeId'),
                'userCreate' => $request->post('userCreate', 0),
                'userRead' => $request->post('userRead', 0),
                'userUpdate' => $request->post('userUpdate', 0),
                'userDelete' => $request->post('userDelete', 0),
                'hotelCreate' => $request->post('hotelCreate', 0),
                'hotelRead' => $request->post('hotelRead', 0),
                'hotelUpdate' => $request->post('hotelUpdate', 0),
                'hotelDelete' => $request->post('hotelDelete', 0),
                'transactionCreate' => $request->post('transactionCreate', 0),
                'transactionRead' => $request->post('transactionRead', 0),
                'transactionUpdate' => $request->post('transactionUpdate', 0),
                'transactionDelete' => $request->post('transactionDelete', 0),
                'travelCreate' => $request->post('travelCreate', 0),
                'travelRead' => $request->post('travelRead', 0),
                'travelUpdate' => $request->post('travelUpdate', 0),
                'travelDelete' => $request->post('travelDelete', 0),
                'diningCreate' => $request->post('diningCreate', 0),
                'diningRead' => $request->post('diningRead', 0),
                'diningUpdate' => $request->post('diningUpdate', 0),
                'diningDelete' => $request->post('diningDelete', 0),
                'transportationCreate' => $request->post('transportationCreate', 0),
                'transportationRead' => $request->post('transportationRead', 0),
                'transportationUpdate' => $request->post('transportationUpdate', 0),
                'transportationDelete' => $request->post('transportationDelete', 0),
                'visaCreate' => $request->post('visaCreate', 0),
                'visaRead' => $request->post('visaRead', 0),
                'visaUpdate' => $request->post('visaUpdate', 0),
                'visaDelete' => $request->post('visaDelete', 0),
                'voucherCreate' => $request->post('voucherCreate', 0),
                'voucherRead' => $request->post('voucherRead', 0),
                'voucherUpdate' => $request->post('voucherUpdate', 0),
                'voucherDelete' => $request->post('voucherDelete', 0),
            ]);

            $userType = UserType::find($request->post('userTypeId'));
            
            $userPermissions->save();
    
            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add User Permission",
                'description' => "Added " . $userType->type . "  in User Permission",
            ]);
            
            return response()->json(['message' => 'User Permission Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateUserPermission(UserPermissionRequest $request, $id)
    {
        try {
            $userPermissions = UserPermission::find($id);
            
            if (!$userPermissions) {
                return response()->json(['message' => 'Error', 'errors' => [['User Permission not found']]], 404);
            } else if($userPermissions->userTypeId != $request->post('userTypeId')) {
                $checker = UserPermission::where('userTypeId', $request->userTypeId)->first();
                if($checker){
                    return response()->json(['message' => 'Error', 'errors' => [['User Type has already been taken.']]]);
                }
            }
             // Update fields
            $userPermissions->userTypeId = $request->post('userTypeId');
            $userPermissions->userCreate = $request->post('userCreate', false);
            $userPermissions->userRead = $request->post('userRead', false);
            $userPermissions->userUpdate = $request->post('userUpdate', false);
            $userPermissions->userDelete = $request->post('userDelete', false);
            $userPermissions->hotelCreate = $request->post('hotelCreate', false);
            $userPermissions->hotelRead = $request->post('hotelRead', false);
            $userPermissions->hotelUpdate = $request->post('hotelUpdate', false);
            $userPermissions->hotelDelete = $request->post('hotelDelete', false);
            $userPermissions->transactionCreate = $request->post('transactionCreate', false);
            $userPermissions->transactionRead = $request->post('transactionRead', false);
            $userPermissions->transactionUpdate = $request->post('transactionUpdate', false);
            $userPermissions->transactionDelete = $request->post('transactionDelete', false);
            $userPermissions->travelCreate = $request->post('travelCreate', false);
            $userPermissions->travelRead = $request->post('travelRead', false);
            $userPermissions->travelUpdate = $request->post('travelUpdate', false);
            $userPermissions->travelDelete = $request->post('travelDelete', false);
            $userPermissions->diningCreate = $request->post('diningCreate', false);
            $userPermissions->diningRead = $request->post('diningRead', false);
            $userPermissions->diningUpdate = $request->post('diningUpdate', false);
            $userPermissions->diningDelete = $request->post('diningDelete', false);
            $userPermissions->transportationCreate = $request->post('transportationCreate', false);
            $userPermissions->transportationRead = $request->post('transportationRead', false);
            $userPermissions->transportationUpdate = $request->post('transportationUpdate', false);
            $userPermissions->transportationDelete = $request->post('transportationDelete', false);
            $userPermissions->visaCreate = $request->post('visaCreate', false);
            $userPermissions->visaRead = $request->post('visaRead', false);
            $userPermissions->visaUpdate = $request->post('visaUpdate', false);
            $userPermissions->visaDelete = $request->post('visaDelete', false);
            $userPermissions->voucherCreate = $request->post('voucherCreate', false);
            $userPermissions->voucherRead = $request->post('voucherRead', false);
            $userPermissions->voucherUpdate = $request->post('voucherUpdate', false);
            $userPermissions->voucherDelete = $request->post('voucherDelete', false);
            
            $userType = UserType::find($request->post('userTypeId'));

            $userPermissions->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update User Permission",
                'description' => "Updated " . $userType->type . "  in User Permission",
            ]);

            return response()->json(['message' => 'User Permission Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteUserPermission(Request $request,$id)
    {
        try {
            $userPermissions = UserPermission::find($id);
            $userType = UserType::find($userPermissions->userTypeId);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Deleted User Permission",
                'description' => "Deleted " . $userType->type . "  in User Permission",
            ]);

            $userPermissions->delete();

            return response()->json(['message' => 'User Permission Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getUserPermissionByUserTypeId($id)
    {
        try {
            $userPermissions = UserPermission::where('userTypeId', $id)->first();
            return $userPermissions;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
