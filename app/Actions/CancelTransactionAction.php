<?php

namespace App\Actions;

use App\Models\Transaction;

class CancelTransactionAction
{
    public function execute($id)
    {
        $transaction = Transaction::find($id);
        $transaction->update([
            'transactionStatusId' => 4
        ]);
    }
}
