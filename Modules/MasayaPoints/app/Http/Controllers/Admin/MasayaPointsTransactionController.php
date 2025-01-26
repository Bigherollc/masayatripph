<?php

namespace Modules\MasayaPoints\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasayaPointsTransactionController extends Controller
{
    public function index()
    {
        return view('masayapoints::admin.transactions.index', [
            'pageType' => 'withHeader',
        ]);
    }
}
