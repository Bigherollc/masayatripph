<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\EmployeeRepository;
use Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use GuzzleHttp\Exception\ClientException;

class EmployeeController extends Controller
{
    protected EmployeeRepository $employeeRepository;

    /**
     * Create a new controller instance.
     *
     * @param EmployeeRepository $employeeRepository
     */
    public function __construct(EmployeeRepository $employeeRepository)
    {
        $this->employeeRepository = $employeeRepository;
        // $this->middleware(['permission:roles list,admin'])->only('index');
        // $this->middleware(['permission:roles create,admin'])->only('create');
        // $this->middleware(['permission:roles update,admin'])->only('edit');
        // $this->middleware(['permission:roles manage status,admin'])->only(['activate', 'deactivate']);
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
        return redirect()->back()->with([
            'response' => $this->employeeRepository->delete($id),
            'pageType' => 'withHeader',
        ]);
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

    public function employeeProfile(Request $request)
    {
        try {
            $id = Auth::id();
            $user = $this->employeeRepository->findOrFail($id);

            return view('admin::employees.profile.index', [
                'pageType' => 'withHeader',
                'user' => $user,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function resetPassword($id)
    {
        try {
            $employee = $this->employeeRepository->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Employee not found');
        }

        $status = Password::broker('admins')->sendResetLink(['email' => $employee->email]);

        if ($status == Password::RESET_LINK_SENT) {
            return redirect()->back()->with('success', 'To reset your password, please check your email.');
        } else {
            return redirect()->back()->with('error', __($status));
        }
    }
}
