<?php

namespace Modules\Preference\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{

    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('preference::admin.currency.index', $data);
    }

    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('preference::admin.currency.create', $data);
    }

    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'id' => $id,
        ];
        return view('preference::admin.currency.edit', $data);
    }

}
