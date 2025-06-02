<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Membership\Models\MembershipPlan;

class MembershipPlanController extends Controller
{

    public function __construct()
    {
        // $this->middleware(['permission:membership plans list,admin'])->only('index');
        // $this->middleware(['permission:membership plans create,admin'])->only(['create', 'store']);
        // $this->middleware(['permission:membership plans update,admin'])->only('edit');
        // $this->middleware(['permission:membership plans delete,admin'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-plan.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-plan.create', $data);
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
        return view('membership::show');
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

        return view('membership::membership-plan.edit', $data);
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
        // return MembershipPlan::find($id)->delete();
    }
}
