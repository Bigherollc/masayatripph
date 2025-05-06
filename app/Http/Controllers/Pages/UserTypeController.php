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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url').'/api/userType/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'id' => $request->input('id'),
                    'type' => $request->input('type'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $userId = Auth::user()['id'];

            $response = $client->request('DELETE', config('app.url').'/api/userType/delete/'.$request->id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
