<?php

namespace Modules\ModuleManager\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Modules\ModuleManager\Facades\Modules;

class ModuleManagerController extends Controller
{
    public function index()
    {
        $modules = Modules::all();

        Inertia::setRootView('ModuleManager::app');



        return inertia('ModuleManager/Index', [

                'modules' => $modules,

        ]);
    }
}
