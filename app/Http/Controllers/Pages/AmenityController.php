<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\Amenity;
use App\Models\RoomAmenity;
use App\Traits\Actions;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class AmenityController extends Controller
{
    use Actions;

    public function index()
    {
        try {
            $amenities = Amenity::all();

            return view('settings.amenity.index', [
                'pageType' => 'withHeader',
                'amenities' => $amenities,

            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function create()
    {
        return view('settings.amenity.create', [
            'pageType' => 'withHeader',
        ]);
    }

    public function store(Request $request)
    {
        try {

            $amenity = new Amenity([
                'icon' => $request->input('icon'),
                'amenity' => $request->input('amenity'),
            ]);

            $amenity->save();

            $this->saveAction(auth()->id(), 'Add Amenity', 'Added '.$request->input('amenity').'  in Amenities');

            return redirect()->back()->withInput()->with([
                'response' => $amenity,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {

            $amenity = Amenity::find($id);

            return view('settings.amenity.edit', [
                'pageType' => 'withHeader',
                'amenity' => $amenity,

            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function update(Request $request, $id)
    {
        try {

            $amenity = Amenity::find($id);
            $amenity->icon = $request->input('icon');
            $amenity->amenity = $request->input('amenity');
            $amenity->save();

            $this->saveAction(auth()->id(), 'Update Amenity', 'Updated '.$request->input('amenity').'  in Amenities');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Amenity Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            $amenity = Amenity::find($id);
            $roomAmenity = RoomAmenity::where('amenityId', $id)->first();

            if ($roomAmenity) {
                $roomAmenity->delete();
            }

            $this->saveAction(auth()->id(), 'Delete Amenity', 'Deleted '.$amenity->amenity.'  in Amenities');
            $amenity->delete();

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Amenity Deleted!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        } catch (\Throwable $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function storeThroughAjax(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', config('app.url').'/api/amenity/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'icon' => $request->input('icon'),
                    'amenity' => $request->input('amenity'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
