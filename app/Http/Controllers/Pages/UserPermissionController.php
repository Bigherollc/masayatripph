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
            $userPermissions = UserPermission::find($id);

            if (! $userPermissions) {
                return response()->json(['message' => 'Error', 'errors' => [['User Permission not found']]], 404);
            } elseif ($userPermissions->userTypeId != $request->input('userTypeId')) {
                $checker = UserPermission::where('userTypeId', $request->userTypeId)->first();
                if ($checker) {
                    return response()->json(['message' => 'Error', 'errors' => [['User Type has already been taken.']]]);
                }
            }

            $userPermissions->userTypeId = $request->input('userTypeId');
            $userPermissions->userCreate = $request->input('userCreate', false);
            $userPermissions->userRead = $request->input('userRead', false);
            $userPermissions->userUpdate = $request->input('userUpdate', false);
            $userPermissions->userDelete = $request->input('userDelete', false);
            $userPermissions->hotelCreate = $request->input('hotelCreate', false);
            $userPermissions->hotelRead = $request->input('hotelRead', false);
            $userPermissions->hotelUpdate = $request->input('hotelUpdate', false);
            $userPermissions->hotelDelete = $request->input('hotelDelete', false);
            $userPermissions->transactionCreate = $request->input('transactionCreate', false);
            $userPermissions->transactionRead = $request->input('transactionRead', false);
            $userPermissions->transactionUpdate = $request->input('transactionUpdate', false);
            $userPermissions->transactionDelete = $request->input('transactionDelete', false);
            $userPermissions->travelCreate = $request->input('travelCreate', false);
            $userPermissions->travelRead = $request->input('travelRead', false);
            $userPermissions->travelUpdate = $request->input('travelUpdate', false);
            $userPermissions->travelDelete = $request->input('travelDelete', false);
            $userPermissions->diningCreate = $request->input('diningCreate', false);
            $userPermissions->diningRead = $request->input('diningRead', false);
            $userPermissions->diningUpdate = $request->input('diningUpdate', false);
            $userPermissions->diningDelete = $request->input('diningDelete', false);
            $userPermissions->transportationCreate = $request->input('transportationCreate', false);
            $userPermissions->transportationRead = $request->input('transportationRead', false);
            $userPermissions->transportationUpdate = $request->input('transportationUpdate', false);
            $userPermissions->transportationDelete = $request->input('transportationDelete', false);
            $userPermissions->visaCreate = $request->input('visaCreate', false);
            $userPermissions->visaRead = $request->input('visaRead', false);
            $userPermissions->visaUpdate = $request->input('visaUpdate', false);
            $userPermissions->visaDelete = $request->input('visaDelete', false);
            $userPermissions->voucherCreate = $request->input('voucherCreate', false);
            $userPermissions->voucherRead = $request->input('voucherRead', false);
            $userPermissions->voucherUpdate = $request->input('voucherUpdate', false);
            $userPermissions->voucherDelete = $request->input('voucherDelete', false);

            $userType = UserType::find($request->input('userTypeId'));
            $userPermissions->save();

            $this->saveAction(auth()->id(), 'Update User Permission', 'Updated '.$userType->type.'  in User Permission');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'User Permission Updated!'],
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
