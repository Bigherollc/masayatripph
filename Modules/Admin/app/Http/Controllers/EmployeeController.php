<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\EmployeeRepository;

class EmployeeController extends Controller
{
    public function __construct(EmployeeRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin::employees.index', [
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

        return view('admin::employees.create', $data);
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
        return view('admin::show');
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

        return view('admin::employees.edit', $data);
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

    public function activate(Request $request, $id)
    {
        return redirect()->back()->with([
            'response' => $this->employeeRepository->activate($request, $id),
            'pageType' => 'withHeader',
        ]);
    }

    public function deactivate(Request $request, $id)
    {
        return redirect()->back()->with([
            'response' => $this->employeeRepository->deactivate($request, $id),
            'pageType' => 'withHeader',
        ]);
    }
}
