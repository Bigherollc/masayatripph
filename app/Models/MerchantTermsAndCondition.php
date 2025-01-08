<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantTermsAndCondition extends Model
{
    use HasFactory;

    protected $table = 'merchantTermsAndConditions';

    protected $fillable = [
        'merchantId',
        'termsAndConditions',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }
}
