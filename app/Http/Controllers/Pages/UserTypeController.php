<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\UserPermission;
use App\Models\UserType;
use App\Traits\Actions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserTypeController extends Controller
{
    use Actions;
    public function index()
    {
        try {
            $userTypes = UserType::get();

            return view('userType.index', [
                'pageType' => 'withHeader',
                'userTypes' => $userTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function store(Request $request)
    {
        try {

            $userType = new UserType([
                'type' => $request->input('type'),
            ]);
            $userType->save();

            $this->saveAction(auth()->id(), 'Add User Type', 'Added '.$request->input('type').'  in User Types');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'User Type Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $userType = UserType::find($request->input('id'));
            $userType->type = $request->input('type');
            $userType->save();

            $this->saveAction(auth()->id(), 'Update User Type', 'Updated '.$request->input('type').'  in User Types');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'User Type Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        try {

            $userType = UserType::find($id);

            $this->saveAction(auth()->id(), 'Delete User Type', 'Deleted '.$userType->type.'  in User Types');

            $userType->delete();

            return redirect()->back()->with([
                'response' => ['message' => 'User Type Deleted!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
