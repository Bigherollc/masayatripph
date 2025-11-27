<?php

namespace App\Http\Controllers;

use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function fetchAllPermission()
    {
        try {
            $permissions = Permission::get();

            return response()->json(['message' => 'Fetched All Permission.', 'permissions' => $permissions], 200);
        } catch (\Exception $e) {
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

            return response()->json(['message' => 'Permission Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updatePermission(PermissionRequest $request)
    {
        try {
            $permission = Permission::find($request->input('id'));
            $permission->permission = $request->input('permission');
            $permission->save();

            return response()->json(['message' => 'Permission Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deletePermission(Request $request, $id)
    {
        try {
            $permission = Permission::find($id);
            $permission->delete();

            return response()->json(['message' => 'Permission Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
