<?php

namespace Modules\GiftVoucher\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GiftVoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('giftvoucher::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('giftvoucher::create');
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
        return view('giftvoucher::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('giftvoucher::edit');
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
