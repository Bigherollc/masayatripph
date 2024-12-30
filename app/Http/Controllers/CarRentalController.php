<?php

namespace App\Http\Controllers;

use App\Http\Requests\CarRentalRequest;
use App\Models\CarRental;
use Illuminate\Http\Request;

class CarRentalController extends Controller
{
    public function getCarRentals()
    {
        try {
            $carRentals = CarRental::with('transportation')->get();
            return response()->json(['message' => 'success', 'carRentals' => $carRentals],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getCarRentalDetails($id)
    {
        try {
            $carRental = CarRental::with('transportation')->find($id);
            return response()->json(['message' => 'success', 'carRental' => $carRental],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeCarRental(CarRentalRequest $request)
    {
        try {
            CarRental::create([
                'transportationId' => $request->input('transportationId'),
                'carModel' => $request->input('carModel'),
                'plateNo' => $request->input('plateNo'),
                'carType' => $request->input('carType'),
                'capacity' => $request->input('capacity'),
            ]);
            return response()->json(['message' => 'Car Rental Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateCarRental(CarRentalRequest $request, $id)
    {
        try {
            $carRental = CarRental::find($id);
            $carRental->transportationId = $request->input('transportationId');
            $carRental->carModel = $request->input('carModel');
            $carRental->plateNo = $request->input('plateNo');
            $carRental->carType = $request->input('carType');
            $carRental->capacity = $request->input('capacity');
            $carRental->save();

            return response()->json(['message' => 'Car Rental Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteCarRental($id)
    {
        try {
            $carRental = CarRental::find($id);
            $carRental->delete();

            return response()->json(['message' => 'Car Rental Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
