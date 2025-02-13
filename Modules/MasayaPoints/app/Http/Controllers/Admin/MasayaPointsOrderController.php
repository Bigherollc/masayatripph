<?php

namespace Modules\MasayaPoints\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasayaPointsOrderController extends Controller
{
    public function index()
    {
        return view('masayapoints::admin.orders.index', [
            'pageType' => 'withHeader',
        ]);
    }

    public function create()
    {
        return view('masayapoints::admin.orders.create', [
            'pageType' => 'withHeader',
        ]);
    }

    public function edit($id)
    {   
        return view('masayapoints::admin.orders.edit', [
            'pageType' => 'withHeader',
            'id' => $id,
        ]);
    }
}
