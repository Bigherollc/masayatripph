<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\VisaFrequentlyAskedQuestionRequest;
use App\Models\VisaFrequentlyAskedQuestions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaFrequentlyAskedQuestionController extends Controller
{
    public $actionHistoryRequest;

    public $actionHistory;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest;
        $this->actionHistory = new ActionHistoryController;
    }

    public function getVisaFaq()
    {
        try {
            $frequentlyAskedQuestions = VisaFrequentlyAskedQuestions::get();

            return response()->json(['frequentlyAskedQuestions' => $frequentlyAskedQuestions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getVisaFaqDetails($id)
    {
        try {
            $frequentlyAskedQuestion = VisaFrequentlyAskedQuestions::find($id);

            return response()->json(['frequentlyAskedQuestion' => $frequentlyAskedQuestion], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveVisaFaq()
    {
        try {
            $frequentlyAskedQuestions = VisaFrequentlyAskedQuestions::where('status', 1)->get();

            return response()->json(['frequentlyAskedQuestions' => $frequentlyAskedQuestions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVisaFaq(VisaFrequentlyAskedQuestionRequest $request)
    {
        try {
            DB::beginTransaction();
            VisaFrequentlyAskedQuestions::create([
                'question' => $request->input('question'),
                'answer' => $request->input('answer'),
                'status' => 1,
            ]);

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Visa FAQ',
                'description' => 'Added '.$request->input('question').' to Visa FAQ',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'FAQ Added!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaFaq(VisaFrequentlyAskedQuestionRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $faq = VisaFrequentlyAskedQuestions::find($id);
            $faq->question = $request->input('question');
            $faq->answer = $request->input('answer');
            $faq->status = $request->input('status');
            $faq->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Visa FAQ',
                'description' => 'Updated '.$request->input('question').' in Visa FAQ',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'FAQ Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateVisaFaq($id)
    {
        try {
            DB::beginTransaction();
            $faq = VisaFrequentlyAskedQuestions::find($id);
            $faq->status = 1;
            $faq->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Activate Visa FAQ',
                'description' => 'Activated '.$faq->question.' in Visa FAQ',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'FAQ Activated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateVisaFaq($id)
    {
        try {
            DB::beginTransaction();
            $faq = VisaFrequentlyAskedQuestions::find($id);
            $faq->status = 0;
            $faq->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Deactivate Visa FAQ',
                'description' => 'Deactivated '.$faq->question.' in Visa FAQ',
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return response()->json(['message' => 'FAQ Deactivated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
