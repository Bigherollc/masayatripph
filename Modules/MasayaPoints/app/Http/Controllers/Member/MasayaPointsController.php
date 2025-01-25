<?php

namespace Modules\MasayaPoints\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasayaPointsController extends Controller
{
    public function index()
    {
        return view('masayapoints::member.index');
    }
}
