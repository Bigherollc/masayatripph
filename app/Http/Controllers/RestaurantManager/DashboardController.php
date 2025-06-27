<?php

namespace App\Http\Controllers\RestaurantManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('restaurant-manager.pages.dashboard');
    }
}
