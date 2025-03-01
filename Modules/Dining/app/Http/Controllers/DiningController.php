<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DiningController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dining::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     *  Show the list of resources.
     */
    public function get()
    {
        $filePath = base_path('Modules/Dining/restaurants.json');

        if (!file_exists($filePath)) {
            return response()->json(["error" => "File not found"], 404);
        }
    
        $json = file_get_contents($filePath);
        $restaurants = json_decode($json, true);

        return response()->json($restaurants);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('dining::restaurant');
    }
    
    /**
     * Show the specified resource.
     */
    public function reservation($id)
    {

        return view('dining::reservation');
    }

    /**
     * Show the specified resource.
     */
    public function partner()
    {

        return view('dining::partner');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('dining::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
