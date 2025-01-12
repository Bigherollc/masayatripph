<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function storeInvoice(Request $request)
    {
        try {
            $invoice = new Invoice([
                'referenceNo' => $request->input('referenceNo'),
            ]);
            $invoice->save();

            return response()->json(['message' => 'Invoice Added!', 'invoice' => $invoice], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
