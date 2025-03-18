<?php

namespace Modules\EmailTemplates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailTemplatesController extends Controller
{
    public function index()
    {
        return view('emailtemplates::index', [
            'pageType' => 'withHeader',
        ]);
    }

    public function show(){
        return view('emailtemplates::create_show', [
            'pageType' => 'withHeader',
        ]);
    }
}
