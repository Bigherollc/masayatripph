<?php

namespace App\Http\Controllers;

use App\Http\Requests\HotelUserRequest;
use App\Models\HotelUser;
use Illuminate\Http\Request;

class HotelUserController extends Controller
{
    public function storeHotelUser(HotelUserRequest $request)   
    {
        try {
            $hotelUser = new HotelUser([
                "hotelId"=> $request->input("hotelId"),
                "userId"=> $request->input("userId"),
                "designation"=> $request->input("designation"),
            ]);

            $hotelUser->save();

            return response()->json(['message' => 'Hotel Admin User Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotelUser(HotelUserRequest $request, $id)   
    {
        try {
            $hotelUser = HotelUser::find($id);
            $hotelUser->hotelId = $request->input('hotelId');
            $hotelUser->userId = $request->input('userId');
            $hotelUser->designation = $request->input('designation');

            $hotelUser->save();

            return response()->json(['message' => 'Hotel Admin User Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
