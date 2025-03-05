<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Dining\Models\Restaurant;
use Illuminate\Support\Facades\Auth;

class DiningController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::client.index');
    }
    /**
     * Show the specified resource.
     */
    public function partner()
    {
        $user = Auth::user();

        if (!empty($user)) {
            if (!$user->isDiningAdmin()) abort(403);

            $restaurant = $user->diningDetails()->restaurant;

            $data = [
                'id' => $user->id,
                'name' => $user->firstName . ' ' . $user->lastName,
                'designation' => $user->diningDetails()->designation,
                'restaurant' => $restaurant,
            ];

            return view('dining::partner', compact('data'));
        }
    }
}
