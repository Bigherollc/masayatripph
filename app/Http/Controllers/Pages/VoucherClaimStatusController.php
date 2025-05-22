<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\VoucherClaimStatus;
use App\Traits\Actions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoucherClaimStatusController extends Controller
{
    use Actions;
    public function index()
    {
        try {
            $voucherClaimStatus = VoucherClaimStatus::all();

            return view('voucherClaimStatus.index', [
                'pageType' => 'withHeader',
                'voucherClaimStatus' => $voucherClaimStatus,

            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function store(Request $request)
    {
        try {
            $voucherClaimStatus = new VoucherClaimStatus([
                'claimStatus' => $request->input('claimStatus'),
            ]);
            $voucherClaimStatus->save();

            $this->saveAction(auth()->id(), 'Add Voucher Claim Status', 'Added '.$request->input('claimStatus').'  in Voucher Claim Status');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Voucher Claim Status Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            $voucherClaimStatus = VoucherClaimStatus::find($request->input('id'));
            $voucherClaimStatus->claimStatus = $request->input('claimStatus');
            $voucherClaimStatus->save();

            $this->saveAction(auth()->id(), 'Update Voucher Claim Status', 'Updated '.$request->input('claimStatus').'  in Voucher Claim Status');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Voucher Claim Status Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
