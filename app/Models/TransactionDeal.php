<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDeal extends Model
{
    use HasFactory;

    protected $table = 'transactionDeals';

    protected $fillable = [
        'transactionId',
        'transactionTypeId',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transactionId', 'id');
    }

    public function transactionType()
    {
        return $this->belongsTo(TransactionType::class, 'transactionTypeId', 'id');
    }

    public function transactionHotelDetail()
    {
        return $this->hasMany(TransactionHotelDetail::class, 'transactionDealsId', 'id');
    }

    public function transactionTravelPackageDetail()
    {
        return $this->hasMany(TransactionTravelPackageDetail::class, 'transactionDealsId', 'id');
    }

    public function transactionVisaDetails()
    {
        return $this->hasMany(TransactionVisaDetails::class, 'transactionDealsId', 'id');
    }

    public function transactionTransportationDetails()
    {
        return $this->hasMany(TransactionTransportationDetail::class, 'transactionDealsId', 'id');
    }

    public function transactionDiningDetail()
    {
        return $this->hasMany(TransactionDiningDetails::class, 'transactionDealsId', 'id');
    }
}
