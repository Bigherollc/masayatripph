<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantPolicy extends Model
{
    use HasFactory;

    protected $table = 'merchantPolicies';

    protected $fillable = [
        'merchantId',
        'daysToCancel',
        'isWithCancellationFee',
        'cancellationFee',
        'isRefundable',
        'refund',
        'policy',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }
}
