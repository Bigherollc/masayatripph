<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionTransportationDetail extends Model
{
    use HasFactory;

    protected $table = 'transactionTransportationDetails';

    protected $fillable = [
        'transactionDealsId',
        'transportationId',
        'voucherNo',
        'count',
        'consumedAt',
    ];

    public function transactionDeal()
    {
        return $this->belongsTo(TransactionDeal::class, 'transactionDealsId', 'id');
    }

    public function transportation()
    {
        return $this->belongsTo(Transportation::class, 'transportationId', 'id');
    }
}
