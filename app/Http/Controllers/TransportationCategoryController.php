<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\TransportationCategoryRequest;
use App\Models\TransportationCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransportationCategoryController extends Controller
{
    public $actionHistoryRequest;

    public $actionHistory;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest;
        $this->actionHistory = new ActionHistoryController;
    }

    public function getTransportationCategories()
    {
        try {
            $categories = TransportationCategory::get();

            return response()->json(['message' => 'success', 'categories' => $categories], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveTransportationCategories()
    {
        try {
            $categories = TransportationCategory::where('status', 1)->get();

            return response()->json(['message' => 'success', 'categories' => $categories], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransportationCategoryDetails($id)
    {
        try {
            $category = TransportationCategory::find($id);

            return response()->json(['message' => 'success', 'category' => $category], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTransportationCategory(TransportationCategoryRequest $request)
    {
        try {
            DB::beginTransaction();
            TransportationCategory::create([
                'transportationCategory' => $request->input('transportationCategory'),
                'status' => 1,
            ]);

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Transportation Category',
                'description' => 'Added '.$request->input('transportationCategory').' to Transportation Category',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Transportation Category Added!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateTransportationCategory(TransportationCategoryRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $category = TransportationCategory::find($id);
            $category->transportationCategory = $request->input('transportationCategory');
            $category->status = $request->input('status');
            $category->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Transportation Category',
                'description' => 'Updated '.$category->transportationCategory.' to '.$request->input('transportationCategory').' in Transportation Category',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Transportation Category Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateTransportationCategory($id)
    {
        try {
            DB::beginTransaction();
            $category = TransportationCategory::find($id);
            $category->status = 1;
            $category->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Activate Transportation Category',
                'description' => 'Activated '.$category->transportationCategory.' in Transportation Category',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Transportation Category Activated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateTransportationCategory($id)
    {
        try {
            DB::beginTransaction();
            $category = TransportationCategory::find($id);
            $category->status = 0;
            $category->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Deactivate Transportation Category',
                'description' => 'Deactivated '.$category->transportationCategory.' in Transportation Category',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'Transportation Category Deactivated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
