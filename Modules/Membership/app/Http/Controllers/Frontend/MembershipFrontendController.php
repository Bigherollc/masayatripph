<?php

namespace Modules\Membership\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class MembershipFrontendController extends Controller
{
    public function index()
    {
        return view('membership::frontend.index');
    }

    public function signup()
    {
        return view('membership::frontend.sign-up');
    }
    public function welcome()
    {
        return view('membership::frontend.welcome');
    }
}
