<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPermissionController extends Controller
{
    use Actions;
    public function index()
    {
        try {
            $userPermissions = UserPermission::with('userType')->get();

            $userTypes = UserType::all();

            return view('userPermission.index', [
                'pageType' => 'withHeader',
                'userPermissions' => $userPermissions,
                'userTypes' => $userTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function store(Request $request)
    {
        try {
            $checker = UserPermission::where('userTypeId', $request->userTypeId)->first();
            if ($checker) {
                return response()->json(['message' => 'Error', 'errors' => [['User Type has already been taken.']]]);
            }

            $userPermissions = new UserPermission([
                'userTypeId' => $request->input('userTypeId'),
                'userCreate' => $request->input('userCreate', 0),
                'userRead' => $request->input('userRead', 0),
                'userUpdate' => $request->input('userUpdate', 0),
                'userDelete' => $request->input('userDelete', 0),
                'hotelCreate' => $request->input('hotelCreate', 0),
                'hotelRead' => $request->input('hotelRead', 0),
                'hotelUpdate' => $request->input('hotelUpdate', 0),
                'hotelDelete' => $request->input('hotelDelete', 0),
                'transactionCreate' => $request->input('transactionCreate', 0),
                'transactionRead' => $request->input('transactionRead', 0),
                'transactionUpdate' => $request->input('transactionUpdate', 0),
                'transactionDelete' => $request->input('transactionDelete', 0),
                'travelCreate' => $request->input('travelCreate', 0),
                'travelRead' => $request->input('travelRead', 0),
                'travelUpdate' => $request->input('travelUpdate', 0),
                'travelDelete' => $request->input('travelDelete', 0),
                'diningCreate' => $request->input('diningCreate', 0),
                'diningRead' => $request->input('diningRead', 0),
                'diningUpdate' => $request->input('diningUpdate', 0),
                'diningDelete' => $request->input('diningDelete', 0),
                'transportationCreate' => $request->input('transportationCreate', 0),
                'transportationRead' => $request->input('transportationRead', 0),
                'transportationUpdate' => $request->input('transportationUpdate', 0),
                'transportationDelete' => $request->input('transportationDelete', 0),
                'visaCreate' => $request->input('visaCreate', 0),
                'visaRead' => $request->input('visaRead', 0),
                'visaUpdate' => $request->input('visaUpdate', 0),
                'visaDelete' => $request->input('visaDelete', 0),
                'voucherCreate' => $request->input('voucherCreate', 0),
                'voucherRead' => $request->input('voucherRead', 0),
                'voucherUpdate' => $request->input('voucherUpdate', 0),
                'voucherDelete' => $request->input('voucherDelete', 0),
            ]);

            $userType = UserType::find($request->input('userTypeId'));
            $userPermissions->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add User Permission',
                'description' => 'Added '.$userType->type.'  in User Permission',
            ]);

            $this->saveAction(auth()->id(),'Add User Permission', 'Added '.$userType->type.'  in User Permission');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'User Permission Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url').'/api/userPermission/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'id' => $request->input('id'),
                    'userTypeId' => $request->input('userTypeId'),
                    'userCreate' => $request->has('userCreate') ? 1 : 0,
                    'userRead' => $request->has('userRead') ? 1 : 0,
                    'userUpdate' => $request->has('userUpdate') ? 1 : 0,
                    'userDelete' => $request->has('userDelete') ? 1 : 0,
                    'hotelCreate' => $request->has('hotelCreate') ? 1 : 0,
                    'hotelRead' => $request->has('hotelRead') ? 1 : 0,
                    'hotelUpdate' => $request->has('hotelUpdate') ? 1 : 0,
                    'hotelDelete' => $request->has('hotelDelete') ? 1 : 0,
                    'transactionCreate' => $request->has('transactionCreate') ? 1 : 0,
                    'transactionRead' => $request->has('transactionRead') ? 1 : 0,
                    'transactionUpdate' => $request->has('transactionUpdate') ? 1 : 0,
                    'transactionDelete' => $request->has('transactionDelete') ? 1 : 0,
                    'travelCreate' => $request->has('travelCreate') ? 1 : 0,
                    'travelRead' => $request->has('travelRead') ? 1 : 0,
                    'travelUpdate' => $request->has('travelUpdate') ? 1 : 0,
                    'travelDelete' => $request->has('travelDelete') ? 1 : 0,
                    'diningCreate' => $request->has('diningCreate') ? 1 : 0,
                    'diningRead' => $request->has('diningRead') ? 1 : 0,
                    'diningUpdate' => $request->has('diningUpdate') ? 1 : 0,
                    'diningDelete' => $request->has('diningDelete') ? 1 : 0,
                    'transportationCreate' => $request->has('transportationCreate') ? 1 : 0,
                    'transportationRead' => $request->has('transportationRead') ? 1 : 0,
                    'transportationUpdate' => $request->has('transportationUpdate') ? 1 : 0,
                    'transportationDelete' => $request->has('transportationDelete') ? 1 : 0,
                    'visaCreate' => $request->has('visaCreate') ? 1 : 0,
                    'visaRead' => $request->has('visaRead') ? 1 : 0,
                    'visaUpdate' => $request->has('visaUpdate') ? 1 : 0,
                    'visaDelete' => $request->has('visaDelete') ? 1 : 0,
                    'voucherCreate' => $request->has('voucherCreate') ? 1 : 0,
                    'voucherRead' => $request->has('voucherRead') ? 1 : 0,
                    'voucherUpdate' => $request->has('voucherUpdate') ? 1 : 0,
                    'voucherDelete' => $request->has('voucherDelete') ? 1 : 0,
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

            $response = $client->request('DELETE', config('app.url').'/api/userPermission/delete/'.$request->id, [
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

    public function show($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/userPermission/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $userPermissions = json_decode($response->getBody()->getContents(), true);

            return $userPermissions;

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }
}
