<?php

namespace App\Http\Controllers;

use App\Models\TransactionDeal;
use Illuminate\Http\Request;

class TransactionDealController extends Controller
{
    public function storeTransactionDeal(Request $request)
    {
        try {
            $transactionDeal = TransactionDeal::create([
                'transactionTypeId' => $request->post('transactionTypeId'),
                'transactionId' => $request->post('transactionId'),
            ]);

            return response()->json(['transactionDeal' => $transactionDeal]);

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
