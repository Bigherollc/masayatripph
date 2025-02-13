<?php

namespace Modules\Preference\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetCurrencyController extends Controller
{
    public function __invoke($currency)
    {

        Session::put('currency', $currency);
        return redirect()->back();
    }
}
