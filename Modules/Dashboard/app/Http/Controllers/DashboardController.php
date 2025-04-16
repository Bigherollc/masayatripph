<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\Dashboard\Repositories\DashboardRepository;

class DashboardController extends Controller
{
    private $dashboardRepository;

    public function __construct(DashboardRepository $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    public function index()
    {
        try {
            return view('dashboard::index', [
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function hotelDashboard(Request $request)
    {
        try {
            return view('dashboard::hotel', [
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function hotelDashboardById(Request $request, $id)
    {
        try {
            $hotelId = Crypt::decryptString($id);

            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('-7 days today'));
                $endDate = date('m/d/Y', strtotime('-1 day today'));
            } else {
                $filter = explode(' - ', $request->input('dates'));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $response = $this->dashboardRepository->getHotelRoomDataById($request, $hotelId);

            // return $response;
            return view('dashboard.hotelAdmin', [
                'response' => $response,
                'pageType' => 'withHeader',
                'dateRange' => $startDate.' - '.$endDate,
                'id' => $id,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function tourDashboard(Request $request)
    {
        try {
            if (Auth::check() && Auth::user()->isCustomer()) {
                return view('error.accessDenied', [
                    'pageType' => 'withHeader',
                ]);
            }
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('-7 days today'));
                $endDate = date('m/d/Y', strtotime('-1 day today'));
            } else {
                $filter = explode(' - ', $request->input('dates'));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $response = $client->request('GET', config('app.url').'/api/dashboard/tours', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'startDate' => date('Y-m-d', strtotime($startDate)),
                    'endDate' => date('Y-m-d', strtotime($endDate)),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            // return $response['topCities'];
            return view('dashboard.tours', [
                'response' => $response,
                'dateRange' => $startDate.' - '.$endDate,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
