<?php

namespace Modules\Preference\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SetLocaleController extends Controller
{
    public function __invoke($lang)
    {

        Session::put('locale', $lang);
        return redirect()->back();
    }
}
