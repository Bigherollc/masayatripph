<?php

namespace Modules\Bookings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class BookingsController extends Controller
{
    public function details($id)
    {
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
