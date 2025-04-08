<?php

namespace Modules\PaymentGateway\Http\Controllers;

use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\PaymentGateway\Models\PaymentMethodCredentials;
use Modules\PaymentGateway\Services\PaymentGatewayService;

class PaymentGatewayController extends Controller
{
    protected PaymentGatewayService $paymentGatewayService;

    public function __construct(PaymentGatewayService  $paymentGatewayService)
    {
//        $this->middleware('maintenance_mode');
        $this->paymentGatewayService = $paymentGatewayService;
    }


    public function index()
    {
        $data['gateway_activations'] = $this->paymentGatewayService->gateway_activations();
        if(!isModuleActive('Bkash')){
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'Bkash'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('SslCommerz')){
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'SslCommerz'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('MercadoPago')){
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'Mercado Pago'){
                    return $item->id;
                }
            });
        }
        return view('paymentgateway::index', [
            "gateway_activations" => $data["gateway_activations"],
            "pageType" => "withHeader"
        ]);
    }



    public function configuration(Request $request)
    {
        $req = $request->except("_token");
        $method_type = $req['method_type']; // This will be "PAYPAL"
        $mode_key = $method_type . '_MODE'; // This will result in "PAYPAL_MODE"
        $mode = isset($data[$mode_key]) ? $data[$mode_key] : null;

        try {
            PaymentMethodCredentials::create([
               'payment_method_id' => $request->id,
                'credentials' => json_encode($request->except(['_token','types']))
            ]);
//            $this->paymentGatewayService->update_gateway_credentials($request->except("_token"));
            Log::info('payment gateway credential update successful.');
            Toastr::success('Configuration updated successfully');
            return redirect()->back();
        }catch(\Exception $e){
            Log::error($e->getMessage());
            Toastr::error('Failed updating payment configuration');
            return redirect()->back();
        }
    }




    public function activation(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);
        try {
            $this->paymentGatewayService->update_activation($request->only('id', 'status'));
            $data['gateway_activations'] = $this->paymentGatewayService->gateway_activations();
            return response()->json([
                'status' => 1,
                'list' => (string)view('paymentgateway::components._all_config_form_list', $data)
            ]);
        }catch(\Exception $e){

            return response()->json([
                'status' => 0
            ]);
        }
    }
}
