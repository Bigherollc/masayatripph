<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantCancellationPolicyRequest;
use App\Http\Requests\MerchantRequest;
use App\Http\Requests\MerchantTermsAndConditionRequest;
use App\Models\ActionHistory;
use App\Models\Merchant;
use Illuminate\Support\Facades\DB;

class MerchantController extends Controller
{
    public $termsAndCondtionsRequest;

    public $policyRequest;

    public $policyController;

    public $termsAndCondtionsController;

    public function __construct()
    {
        $this->termsAndCondtionsRequest = new MerchantTermsAndConditionRequest;
        $this->policyRequest = new MerchantCancellationPolicyRequest;
        $this->termsAndCondtionsController = new MerchantTermsAndConditionsController;
        $this->policyController = new MerchantCancellationPolicyController;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $merchants = Merchant::with('merchantType')->with('merchantTermsAndConditions')->get();

            return response()->json(['message' => 'success', 'merchants' => $merchants], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage-setting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MerchantRequest $request)
    {
        try {
            DB::beginTransaction();
            $merchant = new Merchant([
                'merchantName' => $request->input('merchantName'),
                'merchantTypeId' => $request->input('merchantTypeId'),
                'contactNo' => $request->input('contactNo'),
                'email' => $request->input('email'),
                'status' => 1,
            ]);

            $merchant->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Merchant',
                'description' => 'Added '.$merchant->merchantName.' in Merchants',
            ]);

            $this->termsAndCondtionsRequest->request->add([
                'merchantId' => $merchant->id,
                'termsAndConditions' => $request->input('termsAndConditions'),
            ]);
            $terms = $this->termsAndCondtionsController->addOrUpdate($this->termsAndCondtionsRequest);
            $terms = json_decode($terms->getContent());
            if ($terms->message == 'Error') {
                return $terms;
            }

            DB::commit();

            return response()->json(['message' => 'Merchant Created!', 'id' => $merchant->id], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $merchant = Merchant::with('merchantType')->with('merchantTermsAndConditions')->find($id);

            return response()->json(['message' => 'success', 'merchant' => $merchant], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage-setting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MerchantRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $merchant = Merchant::find($id);
            $merchant->merchantName = $request->input('merchantName');
            $merchant->merchantTypeId = $request->input('merchantTypeId');
            $merchant->contactNo = $request->input('contactNo');
            $merchant->email = $request->input('email');

            $merchant->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Merchant',
                'description' => 'Updated '.$merchant->merchantName.' in Merchants',
            ]);

            $this->termsAndCondtionsRequest->request->add([
                'merchantId' => $merchant->id,
                'termsAndConditions' => $request->input('termsAndConditions'),
            ]);
            $terms = $this->termsAndCondtionsController->addOrUpdate($this->termsAndCondtionsRequest);
            $terms = json_decode($terms->getContent());
            if ($terms->message == 'Error') {
                return $terms;
            }

            DB::commit();

            return response()->json(['message' => 'Merchant Updated!', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage-setting.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            $merchant = Merchant::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Merchant',
                'description' => 'Deleted '.$merchant->merchantName.' in Merchants',
            ]);

            $merchant->delete();

            return response()->json(['message' => 'Merchant Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activate($id)
    {
        try {
            $merchant = Merchant::find($id);
            $merchant->status = 1;

            $merchant->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Activate Merchant',
                'description' => 'Activated '.$merchant->merchantName.' in Merchants',
            ]);

            return response()->json(['message' => 'Merchant Activated', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivate($id)
    {
        try {
            $merchant = Merchant::find($id);
            $merchant->status = 0;

            $merchant->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Activate Merchant',
                'description' => 'Activated '.$merchant->merchantName.' in Merchants',
            ]);

            return response()->json(['message' => 'Merchant Activated', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function transportation()
    {
        try {
            $merchants = Merchant::where('status', 1)->whereHas('merchantType', function ($query) {
                $query->where('isForTransportation', 1);
            })->get();

            return response()->json(['merchants' => $merchants], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function travelPackage()
    {
        try {
            $merchants = Merchant::where('status', 1)->whereHas('merchantType', function ($query) {
                $query->where('isForTours', 1);
            })->get();

            return response()->json(['merchants' => $merchants], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function dining()
    {
        try {
            $merchants = Merchant::where('status', 1)->whereHas('merchantType', function ($query) {
                $query->where('isForDining', 1);
            })->get();

            return response()->json(['merchants' => $merchants], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
