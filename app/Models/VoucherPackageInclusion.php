<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherPackageInclusion extends Model
{
    use HasFactory;

    protected $table = 'voucherPackageInclusions';

    protected $fillable = [
        'voucherInclusionId',
        'voucherId',
        'isHighLight',
    ];

    public function voucherInclusion()
    {
        return $this->belongsTo(VoucherInclusion::class, 'voucherInclusionId', 'id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }
}
