<?php

namespace Modules\StorageSetting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StorageSettingController extends Controller
{


    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('storagesetting::admin.index', $data);
    }
}
