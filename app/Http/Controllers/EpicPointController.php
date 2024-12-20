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
                "prms":{"cid": "'.$request->post('memberId').'",
                        "pin": "'.$request->post('pin').'",
                        "purpose":"comp",
                        "billValue":"'.$request->post('price').'"}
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
                        "cid": "'.$request->post('memberId').'",
                        "otpCode": "'.$request->post('otp').'",
                        "refId": "'.$request->post('refId').'",
                        "ddv": "'.$request->post('price').'",
                        "bil": "'.$request->post('price').'",
                        "tdd": "'.date('Y-m-d').'",
                        "cis": 1,
                        "pci": "XMSY",
                        "cxTdd": "'.date('Y-m-d').'",
                        "frmCil": "MWEB",
                        "acCil": "MSYT",
                        "man": 1,
                        "txid": "'.$request->post('paymentReferenceNo').'"
                        }
            }');
            $data = json_decode($d, true);
            return $data;
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
