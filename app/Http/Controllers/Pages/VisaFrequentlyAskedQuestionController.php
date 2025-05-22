<?php
namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\VisaFrequentlyAskedQuestions;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class VisaFrequentlyAskedQuestionController extends Controller
{
    public function index()
    {
        try {

            return view('visaFAQ.index', [
                'pageType'                 => 'withHeader',
                'frequentlyAskedQuestions' => VisaFrequentlyAskedQuestions::get(),
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            return view('visaFAQ.create', [
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return view('visaFAQ.edit', [
                'pageType' => 'withHeader',
                'question' => VisaFrequentlyAskedQuestions::find($id),
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            VisaFrequentlyAskedQuestions::create([
                'question' => $request->input('question'),
                'answer'   => $request->input('answer'),
                'status'   => 1,
            ]);

            ActionHistory::create([
                'userId'      => Auth::id(),
                'action'      => 'Add Visa FAQ',
                'description' => 'Added ' . $request->input('question') . ' to Visa FAQ',
            ]);

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'FAQ Added!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $faq           = VisaFrequentlyAskedQuestions::find($id);
            $faq->question = $request->input('question');
            $faq->answer   = $request->input('answer');
            $faq->status   = $request->input('status');
            $faq->save();

            ActionHistory::create([
                'userId'      => Auth::id(),
                'action'      => 'Update Visa FAQ',
                'description' => 'Updated ' . $request->input('question') . ' in Visa FAQ',
            ]);
            DB::commit();
            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'FAQ Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            DB::beginTransaction();
            $faqId       = (int) Crypt::decryptString($id);
            $faq         = VisaFrequentlyAskedQuestions::find($faqId);
            $faq->status = 1;
            $faq->save();

            ActionHistory::create([
                'userId'      => Auth::id(),
                'action'      => 'Activate Visa FAQ',
                'description' => 'Activated ' . $faq->question . ' in Visa FAQ',
            ]);
            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'FAQ Activated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }

    public function deactivate($id)
    {
        try {
            DB::beginTransaction();
            $faqId       = (int) Crypt::decryptString($id);
            $faq         = VisaFrequentlyAskedQuestions::find($faqId);
            $faq->status = 0;
            $faq->save();

            ActionHistory::create([
                'userId'      => Auth::id(),
                'action'      => 'Deactivate Visa FAQ',
                'description' => 'Deactivated ' . $faq->question . ' in Visa FAQ',
            ]);
            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'FAQ Deactivated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
