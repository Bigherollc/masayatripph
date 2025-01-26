<?php

namespace Modules\MasayaPoints\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsPrice;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;
use Modules\MasayaPoints\Models\MasayaPointsOrder;
use App\Services\MasayaServices;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\MasayaPoints\Services\MasayaPointsService;

class MasayaPointsController extends Controller
{

    public function points()
    {   

        $masayaPoints = MasayaPoints::firstOrCreate(['user_id' =>  auth()->user()->id]);

        return response()->json([
            'total_points' => $masayaPoints->total_points ?? 0,
            'available_points' => $masayaPoints->available_points ?? 0,
            'used_points' => $masayaPoints->used_points ?? 0
        ], 200);
    }

    public function prices()
    {
        $setting = MasayaPointsSetting::find(1);
        $purchaseRatio = $setting->purchase_ratio;

        $prices = MasayaPointsPrice::query()
            ->orderBy('from_points')
            ->get();

        $point_prices = [];    
        foreach ($prices as $key => $price) {
            for ($i=$price->from_points; $i <=  $price->to_points; $i+=$price->increment_points_by) { 
                $point_prices[] = [
                    'points' => $i,
                    'additional_points' => $i * ($price->extra_points_granted / 100),
                    'extra_points_granted_percentage' => $price->extra_points_granted,
                    'price' => (new MasayaServices)->convert($i * $purchaseRatio)->format()
                ];
            }
        }

        return response()->json([
            'point_prices' => collect($point_prices)
        ], 200);
    }

    public function purchase(Request $request)
    {
        try {

            DB::beginTransaction();

            $setting = MasayaPointsSetting::find(1);
            $purchaseRatio = $setting->purchase_ratio;
            $points = $request->points;
            $extra_points = 0;

            $point_price = MasayaPointsPrice::where('from_points','<=',$points)->where('to_points','>=', $points)->first();
            if($point_price){

                $description = 'Purchase '.$points.' Points for '.(new MasayaServices)->convert($points  * $purchaseRatio)->format();
                if($point_price->extra_points_granted > 0){
                    $extra_points = $points * ($point_price->extra_points_granted / 100);
                    $description .= ', Plus '. $extra_points.' Extra Points Granted';
                } 

                $purchase = new MasayaPointsOrder;
                $purchase->transaction_id = strtotime("now");
                $purchase->user_id = auth()->user()->id;
                $purchase->points = $points;
                $purchase->extra_points = $extra_points;
                $purchase->currency = session('currency') ?? 'PHP';
                $purchase->price = $points  * $purchaseRatio;
                $purchase->status = 'paid';
                $purchase->save();

                (new MasayaPointsService)->add(auth()->user()->id,($points + $extra_points),$description);

                DB::commit();

                return response()->json([
                    'status' => 'success', 
                    'message' => 'Successfully Purchase '.$points.' Points!',
                ],200);
            }

            return response()->json(['error' => 'Points price not found!'], 500);

        } catch (\Exception $e) { 
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ],500);
        }
    }

}
