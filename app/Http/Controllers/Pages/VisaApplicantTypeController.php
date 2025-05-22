<?php
namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\VisaApplicantType;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaApplicantTypeController extends Controller
{
    public function index()
    {
        try {
            return view('visaApplicantType.index', [
                'pageType'       => 'withHeader',
                'applicantTypes' => VisaApplicantType::get(),
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            return view('visaApplicantType.create', [
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            return view('visaApplicantType.edit', [
                'pageType'      => 'withHeader',
                'applicantType' => VisaApplicantType::find($id),
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            VisaApplicantType::create([
                'applicantType' => $request->input('applicantType'),
            ]);

            $actionHistory = ActionHistory::create(
                [
                    'userId'      => Auth::id(),
                    'action'      => 'Add Visa Applicant Type',
                    'description' => 'Added ' . $request->input('applicantType') . ' to Visa Applicant Types',
                ]
            );

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Visa Applicant Type Added!'],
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
            DB::beginTransaction();
            $applicantType                = VisaApplicantType::find($id);
            $applicantType->applicantType = $request->input('applicantType');
            $applicantType->save();

            $actionHistory = ActionHistory::create(
                [
                    'userId'      => Auth::id(),
                    'action'      => 'Update Visa Applicant Type',
                    'description' => 'Updated ' . $applicantType->applicantType . ' to ' . $request->input('applicantType'),
                ]
            );

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Visa Applicant Type Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
