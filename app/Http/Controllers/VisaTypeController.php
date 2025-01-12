<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\VisaTypeRequest;
use App\Models\VisaType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaTypeController extends Controller
{
    public $actionHistoryRequest;

    public $actionHistory;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest;
        $this->actionHistory = new ActionHistoryController;
    }

    public function getVisaTypes()
    {
        try {
            $visaTypes = VisaType::get();

            return response()->json(['visaTypes' => $visaTypes], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getVisaTypeDetails($id)
    {
        try {
            $visaType = VisaType::find($id);

            return response()->json(['visaType' => $visaType], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVisaType(VisaTypeRequest $request)
    {
        try {
            DB::beginTransaction();
            VisaType::create([
                'visaType' => $request->input('visaType'),
                'description' => $request->input('description'),
                'imagePath' => $request->input('imagePath'),
            ]);

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Visa Type',
                'description' => 'Added '.$request->input('visaType').' to Visa Types',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Visa Type Added!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaType(VisaTypeRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $visaType = VisaType::find($id);
            $visaType->visaType = $request->input('visaType');
            $visaType->description = $request->input('description');
            $visaType->imagePath = $request->input('imagePath');
            $visaType->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Visa Type',
                'description' => 'Update '.$request->input('visaType').' in Visa Types',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Visa Type Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
