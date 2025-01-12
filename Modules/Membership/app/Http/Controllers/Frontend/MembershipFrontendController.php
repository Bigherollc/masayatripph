<?php

namespace Modules\Membership\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Modules\Membership\Models\MembershipPlan;

class MembershipFrontendController extends Controller
{

    public function __construct()
    {

    }
    public function index()
    {
        $bg_color = [
            'BRONZE'   => 'tw-from-cyan-400 tw-to-cyan-600',
            'SILVER'   => 'tw-from-gray-300 tw-to-gray-500',
            'GOLD'     => 'tw-from-yellow-500 tw-to-yellow-700',
            'PLATINUM' => 'tw-from-gray-600 tw-to-gray-900',
        ];
        $plans = MembershipPlan::select(['id','name','description'])->get();
        return view('membership::frontend.index',
            [
                'plans'=>$plans,
                'bg_color'=>$bg_color,
            ]
        );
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
