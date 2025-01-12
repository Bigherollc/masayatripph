<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'referenceNo',
    ];

    public function voucherSale()
    {
        return $this->hasMany(VoucherSale::class, 'invoiceId', 'id');
    }
}
