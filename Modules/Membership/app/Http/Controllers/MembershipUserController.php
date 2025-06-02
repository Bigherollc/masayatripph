<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;

class MembershipUserController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['permission:membership users list,admin'])->only('index');
        // $this->middleware(['permission:membership users create,admin'])->only('create');
        // $this->middleware(['permission:membership users update,admin'])->only(['edit']);
    }

    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-user.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-user.create', $data);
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

        return view('membership::membership-user.edit', $data);
    }
}
