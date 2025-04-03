<?php

namespace Modules\UserChangePassword\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserChangePasswordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('userchangepassword::index', [
            'pageType' => 'withHeader',
        ]);
    }

}
