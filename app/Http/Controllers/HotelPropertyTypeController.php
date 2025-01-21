<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyTypeRequest;
use App\Models\ActionHistory;
use App\Models\HotelPropertyType;

class HotelPropertyTypeController extends Controller
{
    public function fetchAllProperty()
    {
        try {
            $propertyTypes = HotelPropertyType::get();
            if(request()->wantsJson()){
                return response()->json(['message' => 'success', 'propertyTypes' => $propertyTypes], 200);
            }else{
                return $propertyTypes;
            }


        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeProperty(PropertyTypeRequest $request)
    {
        try {
            $propertyType = new HotelPropertyType([
                'propertyType' => $request->input('propertyType'),
            ]);

            $propertyType->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Hotel Property Type',
                'description' => 'Added '.$request->input('propertyType').'  in Hotel Property Type',
            ]);

            return response()->json(['message' => 'Property Type Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getProperty($id)
    {
        try {
            $propertyType = HotelPropertyType::find($id);

            return response()->json(['message' => 'success', 'propertyType' => $propertyType], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateProperty(PropertyTypeRequest $request, $id)
    {
        try {
            $propertyType = HotelPropertyType::find($id);
            $propertyType->propertyType = $request->input('propertyType');
            $propertyType->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Hotel Property Type',
                'description' => 'Updated '.$request->input('propertyType').'  in Hotel Property Type',
            ]);

            return response()->json(['message' => 'Property Type Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
