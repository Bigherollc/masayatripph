<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\Hotels\Services\HotelQueryService;

class RatePlanController extends Controller
{
    protected $hotelQueryService;

    public function __construct(HotelQueryService $hotelQueryService)
    {
        $this->hotelQueryService = $hotelQueryService;
    }

    /**
     * Display a listing of the resource.
     *
     * @param string $id
     * @return \Illuminate\View\View
     */
    public function index($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);
            $hotel = $this->hotelQueryService->fetchHotel($id);

            $response = $client->request('GET', config('app.url').'/api/ratePlan/active/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $ratePlans = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/ratePlan/obsolete/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $obsoleteRatePlans = json_decode($response->getBody()->getContents(), true);

            // return $ratePlans['ratePlans'];
            return view('ratePlan.index', array_merge($this->getPermission(), [
                    'pageType' => 'withHeader',
                    'ratePlans' => $ratePlans,
                    'hotelSubCategory' => true,
                    'hotel' => $hotel['hotel'],
                    'obsoleteRatePlans' => $obsoleteRatePlans,
                ])
            );

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/amenity', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $amenities = json_decode($response->getBody()->getContents(), true);

            return view('ratePlan.create', [
                'pageType' => 'withHeader',
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'amenities' => $amenities['amenities'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);

            $response = $client->request('POST', config('app.url').'/api/ratePlan/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'planName' => $request->input('planName'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'inclusions' => $request->input('inclusions'),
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

    public function show($id, $hotelId)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($hotelId);
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/ratePlan/get/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $ratePlan = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/amenity', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $amenities = json_decode($response->getBody()->getContents(), true);

            $ctr = 0;
            foreach ($amenities['amenities'] as $amenity) {
                $amenities['amenities'][$ctr]['isChecked'] = 0;
                foreach ($ratePlan['ratePlan']['inclusion'] as $inclusion) {
                    if ($inclusion['amenityId'] == $amenity['id']) {
                        $amenities['amenities'][$ctr]['isChecked'] = 1;
                    }
                }
                $ctr++;
            }

            return view('ratePlan.edit', [
                'pageType' => 'withHeader',
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'amenities' => $amenities['amenities'],
                'ratePlan' => $ratePlan['ratePlan'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', config('app.url').'/api/ratePlan/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'planName' => $request->input('planName'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'inclusions' => $request->input('inclusions'),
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

    public function delete($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', config('app.url').'/api/ratePlan/delete/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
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

    private function getPermission(): array
    {
        return [
            'can_view' => Auth::guard('admin')->user()->hasPermissionTo('hotel management list'),
            'can_create' => Auth::guard('admin')->user()->hasPermissionTo('hotel management create'),
            'can_update' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update'),
            'can_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
            'can_update_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update') ||
                Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
        ];
    }
}
