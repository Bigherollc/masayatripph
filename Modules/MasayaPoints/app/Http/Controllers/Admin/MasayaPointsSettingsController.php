<?php

namespace Modules\MasayaPoints\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasayaPointsSettingsController extends Controller
{
    public function index()
    {
        return view('masayapoints::admin.settings.index', [
            'pageType' => 'withHeader',
        ]);
    }
}
