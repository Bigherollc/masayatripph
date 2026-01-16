<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dining\Models\UserVoucher;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transactionNumber',
        'userId',
        'paymentReferenceNo',
        'transactionStatusId',
        'unitPrice',
        'currency',
        'amountPaid',
        'totalPrice',
        'paymentMethod',
        'orderDate',
        'addedToCart',
        'cancelledDate',
        'specialRequest',
        'accumulatedMasayaPoints',
        'reasonForCancellation',
        'hasReview',
        'additional_request',
        'intentId',
        'is_modified',
    ];

    protected $casts = [
        'additional_request' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function transactionDeal()
    {
        return $this->hasMany(TransactionDeal::class, 'transactionId', 'id');
    }
    public function transactionType()
    {
        return $this->transactionDeal()->first();
    }

    public function transactionStatus()
    {
        return $this->belongsTo(TransactionStatus::class, 'transactionStatusId', 'id');
    }

    public function guestInformation()
    {
        return $this->hasMany(GuestInformation::class, 'transactionId', 'id');
    }

    public function userVouchers()
    {
        return $this->hasMany(UserVoucher::class, 'transaction_id', 'id');
    }
}
