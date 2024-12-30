<?php

namespace App\Http\Controllers;

use App\Models\TransactionActionHistory;
use Illuminate\Http\Request;

class TransactionActionHistoryController extends Controller
{
    public function fetchAllTransactionActionHistory(Request $request)
    {
        try {
            $actionHistories = TransactionActionHistory::with('user')->with('transaction');

            if ($request->input('userId') > 0) {
                $actionHistories->where('userId', $request->input('userId'));
            }

            if($request->input('search') == 1)
            {
                $actionHistories->where('created_at', '>=', date('Y-m-d', strtotime($request->input('startDate'))))->where('created_at', '<=', date('Y-m-d', strtotime($request->input('endDate'))));
            }

            $actionHistories = $actionHistories->get();

            return response()->json(['message' => 'success', 'actionHistories' => $actionHistories], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function fetchHotelTransactionActionHistory($id, Request $request)
    // {
    //     try {
    //         $startDate = date('Y-m-d', strtotime($request->get('startDate')));
    //         $endDate = date('Y-m-d', strtotime($request->get('endDate')));

    //         $actionHistories = 
    //     }
    // }
}

