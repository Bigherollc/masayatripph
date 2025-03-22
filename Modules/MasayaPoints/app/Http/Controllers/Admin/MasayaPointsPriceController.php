<?php

namespace Modules\MasayaPoints\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasayaPointsPriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('masayapoints::admin.prices.index', [
            'pageType' => 'withHeader',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('masayapoints::admin.prices.create', [
            'pageType' => 'withHeader',
        ]);
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('masayapoints::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('masayapoints::admin.prices.edit', [
            'pageType' => 'withHeader',
            'id' => $id,
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        //
    }
}
