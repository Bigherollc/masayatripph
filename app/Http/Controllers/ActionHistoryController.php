<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActionHistory;
use App\Models\SetPassword;
use App\Http\Requests\ActionHistoryRequest;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use Carbon\Carbon;

class ActionHistoryController extends Controller
{
    public function fetchAllActionHistories()
    {
        try {
            $actionHistories = ActionHistory::with('users')->get();

            return response()->json(['message' => 'Fetched All Action Histories.', 'actionHistories' => $actionHistories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeActionHistories(ActionHistoryRequest $request)
    {
        try {
            $history = new ActionHistory([
                'userId' => $request->input('userId'),
                'action' => $request->input('action'),
                'description' =>$request->input('description'),
            ]);
            
            $history->save();

            return response()->json(['message' => 'Action History Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
