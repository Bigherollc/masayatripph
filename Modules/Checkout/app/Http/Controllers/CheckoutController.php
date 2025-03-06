<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Checkout\Services\AirwallexService;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('checkout::index');
    }
    public function createIntent(Request $request,AirwallexService $airwallexService)
    {
        return $airwallexService->createPaymentIntent(
            $request['amount'],
            $request['currency'],
            $request['merchantOrderId'],
            $request['orderId'],
            $request['returnUrl'],
        );
    }
    public function updateIntent(Request $request,$id,AirwallexService $airwallexService)
    {
        return $airwallexService->updatePaymentIntent(
            $id,
            $request['amount'],
            $request['orderId'],
        );
    }
     public function getIntent($id,AirwallexService $airwallexService)
    {
        return $airwallexService->retrievePaymentIntent($id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function paymentSuccess($id,$type)
    {
        if($type == 'hotel'){

        }
        if($type == 'tour'){

        }
        if($type == 'dining'){

        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('checkout::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('checkout::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
