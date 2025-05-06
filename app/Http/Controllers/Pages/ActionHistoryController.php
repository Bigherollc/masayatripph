<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Controllers\RoomActionHistoryController;
use App\Models\ActionHistory;
use App\Models\Hotel;
use App\Models\TransactionActionHistory;
use App\Models\User;
use App\Models\UserType;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class ActionHistoryController extends Controller
{
    public function index()
    {
        try {
            $actionHistories = ActionHistory::with('users')->get();


            return view('actionHistory.index', [
                'pageType' => 'withHeader',
                'actionHistories' => $actionHistories,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function roomActionHistory(Request $request)
    {
        try {

            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('monday this week'));
                $endDate = date('m/d/Y', strtotime('sunday this week'));
            } else {
                $filter = explode(' - ', $request->input('dates'));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $dateRange = $startDate.' - '.$endDate;
            $search = $request->input('search') == 'on' ? 1 : 0;
            $userId = $request->input('user') == 'all' || empty($request->input('user')) ? 0 : Crypt::decryptString($request->input('user'));
            $hotelId = $request->input('hotel') == 'all' || empty($request->input('hotel')) ? 0 : Crypt::decryptString($request->input('hotel'));

            $data = array_merge($request->all(), [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'userId' => $userId,
                'hotelId' => $hotelId,
                'search' => $search,
            ]);

            $customRequest = new Request($data);
            $actionHistories = (new RoomActionHistoryController())->fetchRoomActionHistories($customRequest);

            $customerId = UserType::customer();
            $users = User::where('userTypeId', '!=', $customerId)->get();
            $hotels = Hotel::with('contactPerson.hotel')->with('hotelFacility.facility')->get();

            return view('actionHistory.room', [
                'pageType' => 'withHeader',
                'actionHistories' => $actionHistories,
                'users' => $users,
                'hotels' => $hotels,
                'dateRange' => $dateRange,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function transactionActionHistory(Request $request)
    {
        try {

            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('monday this week'));
                $endDate = date('m/d/Y', strtotime('sunday this week'));
            } else {
                $filter = explode(' - ', $request->input('dates'));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $dateRange = $startDate.' - '.$endDate;
            $search = $request->input('search') == 'on' ? 1 : 0;
            $userId = $request->input('user') == 'all' || empty($request->input('user')) ? 0 : Crypt::decryptString($request->input('user'));

            $actionHistories = TransactionActionHistory::with('user')->with('transaction');

            if ($userId > 0) {
                $actionHistories->where('userId', $request->input('userId'));
            }
            if ($search == 1) {
                $actionHistories->where('created_at', '>=', date('Y-m-d', strtotime($request->input('startDate'))))->where('created_at', '<=', date('Y-m-d', strtotime($request->input('endDate'))));
            }

            $actionHistories = $actionHistories->get();
            $users = User::with('customer')->get();
            $hotels = Hotel::with('contactPerson.hotel')->with('hotelFacility.facility')->get();

            return view('actionHistory.transaction', [
                'pageType' => 'withHeader',
                'actionHistories' => $actionHistories,
                'users' => $users,
                'hotels' => $hotels,
                'dateRange' => $dateRange,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
