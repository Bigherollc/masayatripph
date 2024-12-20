<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\MerchantType as MerchantTypeModel;
use Illuminate\Http\Request;

class MerchantType extends Controller
{
   

    // public function index(){
    //     $merchantTypes = MerchantTypeModel::all();

    //     return view('merchantType.index',[
    //         'pageType' => 'withHeader',
    //         'merchantTypes' => $merchantTypes,
    //     ]);
    // }
    
    // public function updateStatus(Request $request){
    //     $merchantType = MerchantTypeModel::find($request->id);

    //     if ($merchantType && in_array($request->field, ['isForTours', 'isForDining', 'isForTransportation', 'isForVisa'])) {
    //         $merchantType->update([
    //             $request->field => $request->value
    //         ]);

    //         return response()->json(['success' => true]);
    //     }

    //     return response()->json(['success' => false], 400);
    // }
}
