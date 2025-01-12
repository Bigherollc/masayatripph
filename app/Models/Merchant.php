<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchantName',
        'merchantTypeId',
        'contactNo',
        'email',
        'status',
    ];

    public function merchantPolicy()
    {
        return $this->hasOne(MerchantPolicy::class, 'merchantId', 'id');
    }

    public function merchantTermsAndConditions()
    {
        return $this->hasOne(MerchantTermsAndCondition::class, 'merchantId', 'id');
    }

    public function merchantType()
    {
        return $this->belongsTo(MerchantType::class, 'merchantTypeId', 'id');
    }
}
