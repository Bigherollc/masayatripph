<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionTravelPackageDetail extends Model
{
    use HasFactory;

    protected $table = 'transactionTravelPackageDetails';

    protected $fillable = [
        'transactionDealsId',
        'travelPackageId',
        'count',
        'pax',
        'desiredDate',
        'transactionStatusId',
        'consumedAt',
        'voucherNo',
    ];

    public function transactionDeal()
    {
        return $this->belongsTo(TransactionDeal::class, 'transactionDealsId', 'id');
    }

    public function travelPackage()
    {
        return $this->belongsTo(TravelPackage::class, 'travelPackageId', 'id');
    }
}
