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
                "hotelId"=> $request->post("hotelId"),
                "userId"=> $request->post("userId"),
                "designation"=> $request->post("designation"),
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
            $hotelUser->hotelId = $request->post('hotelId');
            $hotelUser->userId = $request->post('userId');
            $hotelUser->designation = $request->post('designation');

            $hotelUser->save();

            return response()->json(['message' => 'Hotel Admin User Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
