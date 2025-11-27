<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dining\Models\VoucherRestaurant;

class TransactionDiningDetails extends Model
{
    use HasFactory;

    protected $table = 'transactionDiningDetails';

    protected $fillable = [
        'transactionDealsId',
        'voucher_id',
        'voucherNo',
        'count',
        'consumedAt',
    ];

    public function transactionDeals()
    {
        return $this->belongsTo(TransactionDeal::class, 'transactionDealsId', 'id');
    }

    public function voucher()
    {
        return $this->belongsTo(VoucherRestaurant::class, 'voucher_id', 'id');
    }
}
