<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherUserReview extends Model
{
    use HasFactory;

    protected $table = 'voucherUserReviews';

    protected $fillable = [
        'voucherId',
        'userId',
        'service',
        'facility',
        'valueForMoney',
        'safetyMeasures',
        'review',
        'status',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
