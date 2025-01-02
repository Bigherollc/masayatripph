<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionType;
use App\Http\Requests\TransactionTypeRequest;

class TransactionTypeController extends Controller
{
    public function fetchAllTransactionTypes()
    {
        try {
            $transactionTypes = TransactionType::get();

            return response()->json(['message' => 'success', 'transactionTypes' => $transactionTypes],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTransactionType(TransactionTypeRequest $request)
    {
        try {
            $transactionType = new TransactionType([
                'transactionType' => $request->input('transactionType'),
            ]);

            $transactionType->save();
            return response()->json(['message' => 'Transaction Type Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getTransactionType($id)
    {
        try {
            $transactionType = TransactionType::find($id);

            return response()->json(['message' => 'success', 'transactionType' => $transactionType],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function updateTransactionType(TransactionTypeRequest $request, $id)
    {
        try {
            $transactionType = TransactionType::find($id);
            $transactionType->transactionType = $request->input('transactionType');
            $transactionType->save();

            return response()->json(['message' => 'Transaction Type Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function deleteTransactionType($id)
    {
        try {
            TransactionType::find($id)->delete();

            return response()->json(['message' => 'Transaction Type Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
