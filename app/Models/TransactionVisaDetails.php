<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionVisaDetails extends Model
{
    use HasFactory;

    protected $table = 'transactionVisaDetails';

    protected $fillable = [
        'visaId',
        'voucherNo',
        'transactionDealsId',
    ];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visaId', 'id');
    }

    public function transactionDeal()
    {
        return $this->belongsTo(TransactionDeal::class, 'transactionDealsId', 'id');
    }
}
