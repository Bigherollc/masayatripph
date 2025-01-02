<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantTypeRequest;
use App\Models\ActionHistory;
use App\Models\MerchantType;
use Illuminate\Http\Request;

class MerchantTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $merchantTypes = MerchantType::all();

            return response()->json(['message' => 'success', 'merchantTypes' => $merchantTypes], 200);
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
    public function store(MerchantTypeRequest $request)
    {
        try {
            $merchantType = new MerchantType([
                'merchantType' => $request->input('merchantType'),
            ]);
            if ($request->filled('isForTours')) {
                $merchantType->isForTours = 1;
            }

            if ($request->filled('isForDining')) {
                $merchantType->isForDining = 1;
            }

            if ($request->filled('isForTransportation')) {
                $merchantType->isForTransportation = 1;
            }

            if ($request->filled('isForVisa')) {
                $merchantType->isForVisa = 1;
            }

            $merchantType->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Merchant Type",
                'description' => "Added " . $merchantType->merchantType . " in Merchant Types",
            ]);

            return response()->json(['message' => 'Merchant Type Created!', 'id' => $merchantType->id], 200);            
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
            $merchantType = MerchantType::find($id);

            return response()->json(['message' => 'success', 'merchantType' => $merchantType], 200);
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
    public function update(MerchantTypeRequest $request, $id)
    {
        try {
            $merchantType = MerchantType::find($id);
            $merchantType->merchantType = $request->input('merchantType');
            
            if ($request->filled('isForTours')) {
                $merchantType->isForTours = 1;
            }

            if ($request->filled('isForDining')) {
                $merchantType->isForDining = 1;
            }

            if ($request->filled('isForTransportation')) {
                $merchantType->isForTransportation = 1;
            }

            if ($request->filled('isForVisa')) {
                $merchantType->isForVisa = 1;
            }

            $merchantType->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Merchant Type",
                'description' => "Updated " . $merchantType->merchantType . " in Merchant Types",
            ]);

            return response()->json(['message' => 'Merchant Type Updated!', 'id' => $id], 200);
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
            $merchantType = MerchantType::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Merchant Type",
                'description' => "Deleted " . $merchantType->merchantType . " in Merchant Types",
            ]);

            $merchantType->delete();

            return response()->json(['message' => 'Merchant Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
