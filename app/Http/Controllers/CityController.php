<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Models\ActionHistory;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $cities = City::all();

            return response()->json(['message' => 'success', 'cities' => $cities], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CityRequest $request)
    {
        try {
            $city = new City([
                'city' => $request->input('city'),
            ]);

            $city->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add City",
                'description' => "Added " . $city->city . " in Cities",
            ]);

            return response()->json(['message' => 'City Created!', 'id' => $city->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $city = City::find($id);

            return response()->json(['message' => 'success', 'city' => $city], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CityRequest $request, $id)
    {
        try {
            $city = City::find($id);
            $city->city = $request->input('city');

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update City",
                'description' => "Updated " . $city->city . " in Cities",
            ]);

            $city->save();

            return response()->json(['message' => 'City Updated!', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            $city = City::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete City",
                'description' => "Deleted " . $city->city . " in Cities",
            ]);

            $city->delete();
            
            return response()->json(['message' => 'City Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
