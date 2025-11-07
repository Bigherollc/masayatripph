<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\Checkout\Http\Controllers\CheckoutController;

class BookingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware(['permission:bookings list,admin'])->only('details');
        if (Auth::guard('web')->check()) {
            $this->middleware(['permission:bookings list,admin'])->only('details');
        }
    }

    public function details($id)
    {
//        $transactionId = Crypt::decryptString($id);
//        $transaction = Transaction::find($transactionId);
//        if($transaction && $transaction->transactionStatusId === 4){
//            return (new CheckoutController())->cancelBooking($id);
//        }else if($transaction){
//            return (new CheckoutController())->success($transactionId);
//        }else{
//            return redirect()->back();
//        }

        try {

            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $transaction = Transaction::find(Crypt::decryptString($id));

            if($transaction){
                return view('bookings::details', compact('id'));
            }

            return redirect('/membership/my-account');


        } catch (\Throwable $th) {
            return redirect('/membership/my-account');
        }
    }
}
