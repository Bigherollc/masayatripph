<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserService
{
    public function getUsersByUserType(int $userTypeId, Request $request)
    {
        $users = User::with('userType');

        if ($userTypeId == 1) {
            $users = $users->where('userTypeId', UserType::superAdmin())
                           ->with('userType.userPermission');
        }
        
        if ($userTypeId == 2) {
            $users = $users->whereNotIn('userTypeId', [
                UserType::superAdmin(),
                UserType::customer(),
                UserType::diningAdmin(),
            ])->with('hotelUser.hotel');

            if (Auth::user()->isHotelAdmin()) {
                $hotelId = Auth::user()->hotelDetails()->hotelId;
                $users = $users->whereHas('hotelUser.hotel', fn ($q) => $q->where('id', $hotelId));
            }

            if ($request->filled('hotelId') && $request->get('hotelId') > 0) {
                $users = $users->whereHas('hotelUser', fn ($q) => $q->where('hotelId', $request->get('hotelId')));
            }
        }
        
        if ($userTypeId == 3) {
            $users = $users->where('userTypeId', UserType::customer())->with('customer');
        } 
        
        if ($userTypeId == 4) {
            $users = $users->where('userTypeId', UserType::diningAdmin())->with('diningUser.restaurant');

            if (Auth::user()->isDiningAdmin()) {
                $restaurantId = Auth::user()->diningDetails()->restaurantId;
                $users = $users->whereHas('diningUser.restaurant', fn ($q) => $q->where('id', $restaurantId));
            }

            if ($request->filled('restaurantId') && $request->get('restaurantId') !== 'All') {
                $users = $users->whereHas('diningUser', fn ($q) => $q->where('restaurantId', $request->get('restaurantId')));
            }
        }

        return $users->get();
    }
}
