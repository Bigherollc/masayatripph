<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherImage extends Model
{
    use HasFactory;

    protected $table = 'voucherImages';

    protected $fillable = [
        'voucherId',
        'imagePath',
        'isPrimary',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }
}
