<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Models\ActionHistory;

class ActionHistoryController extends Controller
{
    public function fetchAllActionHistories()
    {
        try {
            $actionHistories = ActionHistory::with('users')->get();

            return response()->json(['message' => 'Fetched All Action Histories.', 'actionHistories' => $actionHistories], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeActionHistories(ActionHistoryRequest $request)
    {
        try {
            $history = new ActionHistory([
                'userId' => $request->input('userId'),
                'action' => $request->input('action'),
                'description' => $request->input('description'),
            ]);

            $history->save();

            return response()->json(['message' => 'Action History Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
