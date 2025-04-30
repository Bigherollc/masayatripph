<?php
namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActionHistoryRequest;
use App\Models\ActionHistory;
use App\Models\VisaType;
use DB;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VisaTypeController extends Controller
{
    public $actionHistoryRequest;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest;
    }

    public function index()
    {
        try {
            $visaTypes = VisaType::get();

            return view('visaType.index', [
                'pageType'  => 'withHeader',
                'visaTypes' => $visaTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            return view('visaType.create', [
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $visaTypes = VisaType::find($id);
            return view('visaType.edit', [
                'pageType' => 'withHeader',
                'visaType' => $visaTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image' => 'max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $image = Storage::disk('s3')->put('visa_type', $request->file('image'));
            } else {
                $response = ['errors' => ['Image is required.'], 'message' => 'Image Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            DB::beginTransaction();
            VisaType::create([
                'visaType'    => $request->input('visaType'),
                'description' => $request->input('description'),
                'imagePath'   => "visa_type/" . $request->image->getClientOriginalName(),
            ]);
            $actionHistory = ActionHistory::create(
                [
                    'userId'      => Auth::id(),
                    'action'      => 'Add Visa Type',
                    'description' => 'Added ' . $request->input('visaType') . ' to Visa Types',
                ]
            );

            if ($actionHistory->message == 'Error') {
                return $actionHistory;
            }

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Visa Type Added!'],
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
            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image' => 'max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $image = Storage::disk('s3')->put('visa_type', $request->file('image'));
            } else {
                $image = $request->input('savedImage');
            }
            $visaType              = VisaType::find($id);
            $visaType->visaType    = $request->input('visaType');
            $visaType->description = $request->input('description');
            $visaType->imagePath   = "visa_type/" . $request->image->getClientOriginalName();
            $visaType->save();
            $actionHistory = ActionHistory::create(
                [
                    'userId'      => Auth::id(),
                    'action'      => 'Update Visa Type',
                    'description' => 'Updated ' . $request->input('visaType') . ' in Visa Types',
                ]
            );

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Visa Type Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
        }
    }
}
