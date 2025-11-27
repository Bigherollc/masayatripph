<?php

namespace Modules\Preference\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Preference\Models\Language;

class LanguageController extends Controller
{

    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('preference::admin.language.index', $data);
    }

    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('preference::admin.language.create', $data);
    }

    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'id' => $id,
        ];
        return view('preference::admin.language.edit', $data);
    }

    public function show($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'language' => Language::find($id),
        ];
        return view('preference::admin.language.show', $data);
    }
}
