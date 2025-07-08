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
        $manager = Auth::guard('partner')->user();

        if (!$manager || !$manager->hasRole('Restaurant Manager')) {
            return redirect()->route('partner.loginForm');
        }

        // Load the restaurant relationship
        $manager->load('restaurant');

        // Determine the designation based on the restaurant manager role
        $designation = 'Restaurant Manager'; // Default
        if ($manager && in_array($manager->role, ['owner', 'manager', 'staff'])) {
            $designation = ucfirst($manager->role);
        }

        $data = [
            'id'          => $manager->id,
            'name'        => $manager->firstName . ' ' . $manager->lastName,
            'designation' => $designation,
            'restaurant'  => $manager->restaurant,
            'manager'     => $manager,
            'hasRestaurant' => $manager->restaurant_id !== null,
            'role'        => $manager->role,
            'validRoles'  => ['owner', 'manager', 'staff'],
        ];

        return view('restaurantmanagers::partner.index', [
            'data' => $data,
            'pageType' => 'withHeader',
        ]);
    }
}
