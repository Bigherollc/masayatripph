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
            return redirect()->to('/admin/masaya-points/transactions');
        }

        $fileName = 'masaya_points_transactions.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Id', 'User', 'From', 'To', 'Description', 'Transaction Date'];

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
                    $firstName . ' ' . $lastName,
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

    public function deletePointTransaction(Request $request)
    {

        $deleteIds = [
            1,
            2,
            7,
            8,
            9,
            10,
            12,
            15,
            16,
            17,
            18,
            19,
            20,
            21,
            22,
            23,
            24,
            25,
            26,
            27,
            28,
            29,
            30,
            31,
            32,
            33,
            34,
            35,
            36,
            37,
            38,
            39,
            40,
            41,
            42,
            51,
            52,
            53,
            54,
            55,
            56,
            57,
            58,
            59,
            65,
            66,
            67,
            68,
            69,
            73,
            74,
            75,
            76,
            77,
            78,
            79,
            80,
            81,
            82,
            83,
            84,
            85,
            87,
            86,
            88,
            89,
            90,
            91,
            92,
            93,
            94,
            95,
            96,
            97,
            98,
            99,
            100,
            101,
            102,
            103,
            106,
            107,
            108,
            109,
            110,
            111,
            112,
            113,
            114,
            115,
            116,
            117,
            118,
            119,
            120,
            121,
            122,
            123,
            124,
            125,
            126,
            127,
            128,
            129,
            130,
            131,
            132,
            134,
            133,
            135,
            137,
            138,
            139,
            140,
            141,
            142,
            143,
            144,
            145,
            146,
            147,
            148,
            149,
            150,
            151,
            152,
            153,
            154,
            155,
            156,
            157,
            158,
            159,
            160,
            162,
            163,
            165,
            166,
            168,
            171,
            173,
            175,
            176,
            178,
            179,
            180,
            182,
            181,
            185,
            186,
            187,
            188,
            189,
            190,
            191,
            192,
            193,
            194,
            195,
            196,
            197,
            198,
            199,
            200,
            201,
            202,
            203,
            205,
            206,
            207,
            208,
            209,
            210,
            211,
            212,
            213,
            214,
            215,
            217,
            218,
            219,
            220,
            221,
            222,
            223,
            224,
            225,
            226,
            227,
            228,
            230,
            231,
            232,
            233,
            234,
            235,
            236,
            237,
            238,
            239,
            240,
            241,
            242,
            243,
            244,
            245,
            247,
            248,
            250,
            251,
            252,
            254,
            255
        ];
        MasayaPointsTransaction::whereIn('id', $deleteIds)->delete();
        return redirect()->to('/admin/masaya-points/transactions');
    }
}
