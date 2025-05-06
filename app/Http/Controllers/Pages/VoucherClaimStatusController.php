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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url').'/api/voucherclaimstatus/update', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'id' => $request->input('id'),
                    'claimStatus' => $request->input('claimStatus'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
