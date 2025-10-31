<?php

namespace Modules\MasayaPoints\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class MasayaPointsTransactionController extends Controller
{
    public function index()
    {
        return view('masayapoints::admin.transactions.index', [
            'pageType' => 'withHeader',
        ]);
    }

    public function exportTransactions()
    {
        $transactions = MasayaPointsTransaction::with('user')->whereHas('user')->orderBy('created_at', 'asc')->get();


        if ($transactions->isEmpty()) {
            session()->flash('error', 'No transactions found to export.');
            return;
        }

        $fileName = 'masaya_points_transactions.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Id', 'User', 'From', 'To','Description','Transaction Date'];

        $callback = function () use ($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $transaction) {
                $memberId = $transaction->id ?? '';
                $firstName = $transaction->user->firstName ?? '';
                $lastName = $transaction->user->lastName ?? '';
                $from = $transaction->from ?? '';
                $to = $transaction->to ?? '';
                $description = $transaction->description ?? '';

                fputcsv($file, [
                    $memberId,
                    $firstName.' '.$lastName,
                    $from,
                    $to,
                    $description,
                    date('d-m-Y', strtotime($transaction->created_at))

                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
