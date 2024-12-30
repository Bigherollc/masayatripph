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
                'transactionTypeId' => $request->input('transactionTypeId'),
                'transactionId' => $request->input('transactionId'),
            ]);

            return response()->json(['transactionDeal' => $transactionDeal]);

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
