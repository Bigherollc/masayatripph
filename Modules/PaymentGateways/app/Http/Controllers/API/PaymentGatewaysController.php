<?php

namespace Modules\PaymentGateways\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\PaymentGateways\Transformers\PaymentGatewayResource;
use Illuminate\Http\Request;

class PaymentGatewaysController extends Controller
{
 
    public function index()
    {
        $payment_gateways = PaymentGateway::get();

        return response()->json([
            'payment_gateways' => PaymentGatewayResource::collection($payment_gateways)
        ], 200);
    }
}
