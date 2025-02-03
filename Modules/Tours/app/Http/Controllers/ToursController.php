<?php

namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class ToursController extends Controller
{
   
    public function index()
    {
        return view('tours::index');
    }

    public function details($id)
    {
        try {
            
            return view('tours::details', compact('id'));

        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }

    public function checkout($id)
    {
        try {
            
            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $transaction = Transaction::find(Crypt::decryptString($id));
            if($transaction && $transaction->transactionStatusId != TransactionStatus::paid()){
                return view('tours::checkout', compact('id'));
            }

            return redirect('/tours');
    

        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }
}
