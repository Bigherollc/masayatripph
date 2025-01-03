<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MembershipPrivilegesController extends Controller
{
    public function index()
    {
        $data = [
            'pageType' => 'withHeader'
        ];
        return view('membership::membership-privileges.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader'
        ];
        return view('membership::membership-privileges.create',$data);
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
        return view('membership::membership-privileges.edit',$data);
    }

}
