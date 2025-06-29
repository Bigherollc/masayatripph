<?php

namespace Modules\RestaurantManager\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Dining\Models\Restaurant;

class PartnerController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = Auth::user();

        if (!empty($user)) {
            // if (!$user->isDiningAdmin()) {
            //     abort(403);
            // }

            // $restaurant = $user->diningDetails()->restaurant;

            $data = [
                'id'          => $user->id,
                'name'        => $user->firstName . ' ' . $user->lastName,
                // 'designation' => $user->diningDetails()->designation,
                'designation' => 'Manager',
                'restaurant'  => Restaurant::first(),
            ];
            return view('restaurantmanager::partner.index', [
                'data' => $data,
            ]);
        }
    }
}
