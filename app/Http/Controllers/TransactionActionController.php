<?php

namespace App\Http\Controllers;

use App\Actions\CancelTransactionAction;
use App\Actions\ConfirmTransactionAction;
use Illuminate\Http\Request;

class TransactionActionController extends Controller
{
    public function confirm($id,ConfirmTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }

    public function cancel($id,CancelTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }
}
