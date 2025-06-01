<?php

namespace Modules\RolePermissions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['permission:users list,admin'])->only('index');
        // $this->middleware(['permission:users create,admin'])->only('create');
        // $this->middleware(['permission:users update,admin'])->only('edit');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('rolepermissions::roles.index', [
            'pageType' => 'withHeader'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('rolepermissions::roles.create', $data);
    }

    /**
     * Store a newly created resource in storage.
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
        return view('rolepermissions::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'id' => $id,
        ];

        return view('rolepermissions::roles.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
