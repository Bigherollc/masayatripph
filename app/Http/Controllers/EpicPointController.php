<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EpicPointController extends Controller
{
    public function sendOtp(Request $request)
    {
        try {
            $user = env('NWR_USERID');
            $key = env('NWR_KEY');
            $phoenix = new PhoenixController($user,$key);

            $d = $phoenix->send('{
                "cgrp":"$members",
                "cmnd":"sendOTPbyMobile",
                "prms":{"cid": "'.$request->input('memberId').'",
                        "pin": "'.$request->input('pin').'",
                        "purpose":"comp",
                        "billValue":"'.$request->input('price').'"}
            }');
            $data = json_decode($d, true);
            return $data;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function verify(Request $request)
    {
        try {
            $user = env('NWR_USERID');
            $key = env('NWR_KEY');
            $phoenix = new PhoenixController($user,$key);
            $d = $phoenix->send('{
                "cgrp":"comp",
                "cmnd":"issue-wotp",
                "prms":{
                        "cid": "'.$request->input('memberId').'",
                        "otpCode": "'.$request->input('otp').'",
                        "refId": "'.$request->input('refId').'",
                        "ddv": "'.$request->input('price').'",
                        "bil": "'.$request->input('price').'",
                        "tdd": "'.date('Y-m-d').'",
                        "cis": 1,
                        "pci": "XMSY",
                        "cxTdd": "'.date('Y-m-d').'",
                        "frmCil": "MWEB",
                        "acCil": "MSYT",
                        "man": 1,
                        "txid": "'.$request->input('paymentReferenceNo').'"
                        }
            }');
            $data = json_decode($d, true);
            return $data;
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
