<?php

namespace Modules\MasayaPoints\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\EpicService;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsPrice;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;
use Modules\MasayaPoints\Models\MasayaPointsOrder;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\MasayaPoints\Services\MasayaPointsService;
use Str;

class MasayaPointsController extends Controller
{

    protected $epicService;
    public function __construct(EpicService $epicService)
    {
        $this->epicService = $epicService;
    }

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
            for ($i = $price->from_points; $i <=  $price->to_points; $i += $price->increment_points_by) {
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

            $point_price = MasayaPointsPrice::where('from_points', '<=', $points)->where('to_points', '>=', $points)->first();
            if ($point_price) {

                $description = 'Purchase ' . $points . ' Points for ' . (new MasayaServices)->convert($points  * $purchaseRatio)->format();
                if ($point_price->extra_points_granted > 0) {
                    $extra_points = $points * ($point_price->extra_points_granted / 100);
                    $description .= ', Plus ' . $extra_points . ' Extra Points Granted';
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

                (new MasayaPointsService)->add(auth()->user()->id, ($points + $extra_points), $description);

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully Purchase ' . $points . ' Points!',
                ], 200);
            }

            return response()->json(['error' => 'Points price not found!'], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function sendOtp(Request $request)
    {
        $dummyResponse = [
        "success" => true,
        "message" => "Login successful, OTP sent",
        "data" => [
            "request" => [
                "cgrp" => "$members",
                "cmnd" => "sendOTPbyMobile",
                "prms" => [
                    "cid" => "9000012657",
                    "pin" => "111111",
                    "purpose" => "comp",
                    "valPin" => "1"
                ],
                "uid" => "",
                "upw" => "",
                "wgrp" => "MEML",
                "uip" => null,
                "uag" => null
            ],
            "exitCode" => 1,
            "response" => [
                "cid" => "9000012657",
                "refId" => "256415",
                "smsSrvcRsp" => "200",
                "last4Digits" => "2451"
            ]
        ]
    ];

    return response()->json($dummyResponse, 200);

        $request->validate([
            'cid' => 'required|string',
            'pin' => 'required|integer',
        ], [
            'cid.required' => 'Member Id is required',
            'pin.required' => 'PIN is required',
            'pin.integer' => 'PIN must be a number',
        ]);

        $cid = $request->input('cid');
        $pin = $request->input('pin');
        // dd($cid, $pin);
        $payload = [
            "cgrp" => "\$members",
            "cmnd" => "sendOTPbyMobile",
            "prms" => [
                "cid" => $cid,
                "pin" => $pin,
                "purpose" => "comp"
            ],
        ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        $response = $this->epicService->send($jsonPayload);
        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                "success" => false,
                "message" => "Invalid API response: " . json_last_error_msg()
            ], 500);
        }

        if ($data['exitCode'] == 0) {
            return response()->json([
                "success" => false,
                "message" => $data['response']['error'] ?? "Login failed"
            ], 400);
        }

        return response()->json([
            "success" => true,
            "message" => "Login successful, OTP sent",
            "data" => $data
        ]);
    }



    public function redeemPoint(Request $request)
    {
        $request->validate([
            'cid' => 'required|string',
            'otp' => 'required|string',
            'points' => 'required|integer',
        ]);

        $cid = $request->input('cid');
        $otp = $request->input('otp');
        $points = $request->input('points');
        $refId = $request->input('refId');
        $date = Carbon::now()->format('Y-m-d');

        $payload = [
            "cgrp" => "comp",
            "cmnd" => "issue-wotp",
            "prms" => [
                "cid" => $cid,
                "otpCode" => $otp,
                "refId" => $refId,
                "ddv" => $points,
                "bil" => $points,
                "tdd" => $date,
                "cis" => 1,
                "pci" => "XMSY",
                "cxTdd" => $date,
                "frmCil" => "MWEB",
                "acCil" => "MSYT",
                "man" => 1,
                "txid" => uniqid('TXID_', true)
            ]
        ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        $response = $this->epicService->send($jsonPayload);
        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                "success" => false,
                "message" => "Invalid API response: " . json_last_error_msg()
            ], 500);
        }

        if ($data['exitCode'] == 0) {
            return response()->json([
                "success" => false,
                "message" => $data['response']['error'] ?? "Redeem failed"
            ], 400);
        }

        if ($data['exitCode'] == 0) {
            $userId = auth()->id();
            (new MasayaPointsService)->add($userId, $points, 'Epic point Redeem Reward');
        }

        return response()->json([
            "success" => true,
            "message" => "Redeem successful",
            "data" => $data
        ]);
    }
}
