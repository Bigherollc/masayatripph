<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permission;
use App\Models\SetPassword;
use App\Http\Requests\PermissionRequest;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class PermissionController extends Controller
{
    public function fetchAllPermission()
    {
        try {
            $permissions = Permission::get();

            return response()->json(['message' => 'Fetched All Permission.', 'permissions' => $permissions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storePermission(PermissionRequest $request)
    {
        try {
            $permission = new Permission([
                'permission' => $request->input('permission'),
            ]);
            
            $permission->save();

            return response()->json(['message' => 'Permission Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updatePermission(PermissionRequest $request)
    {
        try {
            $permission = Permission::find($request->input('id'));
            $permission->permission = $request->input('permission');
            $permission->save();

            return response()->json(['message' => 'Permission Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deletePermission(Request $request,$id)
    {
        try {
            $permission = Permission::find($id);
            $permission->delete();

            return response()->json(['message' => 'Permission Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
