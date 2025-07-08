<?php

namespace Modules\RestaurantManagers\Http\Controllers;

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
        $user = Auth::guard('partner')->user();

        if (!$user || !$user->hasRole('Restaurant Manager')) {
            return redirect()->route('partner.loginForm');
        }

        // Get the restaurant manager record for this user
        $manager = $user->restaurantManagers()->with('restaurant')->active()->first();

        // Determine the designation based on the restaurant manager role
        $designation = 'Restaurant Manager'; // Default
        if ($manager && in_array($manager->role, ['owner', 'manager', 'staff'])) {
            $designation = ucfirst($manager->role);
        }

        $data = [
            'id'          => $user->id,
            'name'        => $user->firstName . ' ' . $user->lastName,
            'designation' => $designation,
            'restaurant'  => $manager && $manager->restaurant ? $manager->restaurant : null,
            'manager'     => $manager,
            'hasRestaurant' => $manager && $manager->restaurant_id !== null,
            'role'        => $manager ? $manager->role : null,
            'validRoles'  => ['owner', 'manager', 'staff'],
        ];

        return view('restaurantmanagers::partner.index', [
            'data' => $data,
            'pageType' => 'withHeader',
        ]);
    }
}
