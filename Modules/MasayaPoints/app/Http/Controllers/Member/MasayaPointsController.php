<?php

namespace Modules\MasayaPoints\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Checkout\Models\PaymentIntent;
use Modules\Checkout\Services\AirwallexService;
use Modules\Coupon\Models\UserCoupon;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsOrder;
use Modules\MasayaPoints\Models\MasayaPointsPrice;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Services\MasayaPointsService;

class MasayaPointsController extends Controller
{

    public function __construct()
    {
        // $this->middleware(['permission:masaya point list,admin'])->only('index');
        // $this->middleware(['permission:masaya point purchase,admin'])->only(['purchase', 'stripePurchase']);
    }

    public function index()
    {
        return view('masayapoints::member.index');
    }

    public function purchase($id, AirwallexService $airwallexService){
        $intent = $airwallexService->retrievePaymentIntent($id);

        try {

            DB::beginTransaction();

            $setting = MasayaPointsSetting::find(1);
            $purchaseRatio = $setting->purchase_ratio;
            $points = $intent['metadata']['masaya_points'];
            $extra_points = 0;

            $point_price = MasayaPointsPrice::where('from_points','<=',$points)->where('to_points','>=', $points)->first();
            if($point_price){

                $description = 'Purchase '.$points.' Points for '.(new MasayaServices)->convert($points  * $purchaseRatio)->format();
                if($point_price->extra_points_granted > 0){
                    $extra_points = $points * ($point_price->extra_points_granted / 100);
                    $description .= ', Plus '. $extra_points.' Extra Points Granted';
                }

                $purchase = new MasayaPointsOrder;
                $purchase->transaction_id = $id;
                $purchase->user_id = auth()->user()->id;
                $purchase->points = $points;
                $purchase->extra_points = $extra_points;
                $purchase->currency = $intent['currency'];
                $purchase->price = $intent['amount'];
                $purchase->status = 'paid';
                $purchase->save();

                (new MasayaPointsService)->add(auth()->user()->id,($points + $extra_points),$description);

                DB::commit();

                session()->flash('success', 'Masaya Points Purchase Successful.');
                return redirect()->back();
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
    public function stripePurchase($id){
        $intent = PaymentIntent::find($id);

        try {

            DB::beginTransaction();

            $setting = MasayaPointsSetting::find(1);
            $purchaseRatio = $setting->purchase_ratio;
            $points = $intent['metadata']['masaya_points'];
            $extra_points = 0;

            $point_price = MasayaPointsPrice::where('from_points','<=',$points)->where('to_points','>=', $points)->first();
            if($point_price){

                $description = 'Purchase '.$points.' Points for '.(new MasayaServices)->convert($points  * $purchaseRatio)->format();
                if($point_price->extra_points_granted > 0){
                    $extra_points = $points * ($point_price->extra_points_granted / 100);
                    $description .= ', Plus '. $extra_points.' Extra Points Granted';
                }

                $purchase = new MasayaPointsOrder;
                $purchase->transaction_id = $id;
                $purchase->user_id = auth()->user()->id;
                $purchase->points = $points;
                $purchase->extra_points = $extra_points;
                $purchase->currency = $intent['currency'];
                $purchase->price = $intent['amount'];
                $purchase->status = 'paid';
                $purchase->save();

                (new MasayaPointsService)->add(auth()->user()->id,($points + $extra_points),$description);

                DB::commit();

                session()->flash('success', 'Masaya Points Purchase Successful.');
                return redirect('/membership/my-account');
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
