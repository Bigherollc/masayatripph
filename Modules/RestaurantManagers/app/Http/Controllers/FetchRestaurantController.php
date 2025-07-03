<?php

namespace Modules\RestaurantManagers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Dining\Models\Restaurant;

class FetchRestaurantController extends Controller
{
    public function __invoke(Request $request)
    {
        $franchiseId = $request->input('franchise_id');
        $perPage = 10;
        $page = $request->input('page', 1);
        $search = $request->input('q');

        $query = Restaurant::where('franchise_id', $franchiseId);
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $restaurants = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'results' => $restaurants->map(function ($restaurant) {
                return [
                    'id' => $restaurant->id,
                    'text' => $restaurant->name
                ];
            }),
            'pagination' => [
                'more' => $restaurants->hasMorePages()
            ],
        ]);
    }
}
