<?php

namespace Modules\Page\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContactUsController extends Controller
{

    public function index()
    {
        return inertia('Page::Templates/ContactUs');
    }


}
