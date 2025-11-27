<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dining extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucherId',
        'merchantId',
        'latitude',
        'longitude',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }
}
