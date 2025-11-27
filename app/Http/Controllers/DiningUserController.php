<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiningUserRequest;
use App\Models\DiningUser;

class DiningUserController extends Controller
{
    public function storeDiningUser(DiningUserRequest $request)
    {
        try {
            $diningUser = new DiningUser([
                'restaurantId' => $request->input('restaurantId'),
                'userId' => $request->input('userId'),
                'designation' => $request->input('designation'),
            ]);

            $diningUser->save();

            return response()->json(['message' => 'Dining Admin User Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateDiningUser(DiningUserRequest $request, $id)
    {
        try {
            $diningUser = DiningUser::find($id);
            $diningUser->restaurantId = $request->input('hotelId');
            $diningUser->userId = $request->input('userId');
            $diningUser->designation = $request->input('designation');

            $diningUser->save();

            return response()->json(['message' => 'Dining Admin User Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
