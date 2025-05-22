<?php

namespace Modules\StorageSetting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StorageSettingController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:storage setting list,admin'])->only('index');
        $this->middleware(['permission:storage setting create,admin'])->only(['show']);
    }

    public function index()
    {

        //\Log::debug('Storage Setting Module index is healthy');
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('storagesetting::admin.index', $data);
    }

    public function show()
    {
       // \Log::debug('Storage Setting Module index is healthy');
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('storagesetting::admin.index', $data);
    }

    // public function show()
    // {
    //     return response('Storage Setting Module show is healthy', 200)
    //     ->header('Content-Type', 'text/plain');
    // }
}
