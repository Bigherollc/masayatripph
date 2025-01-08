<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherPackageExclusion extends Model
{
    use HasFactory;

    protected $table = 'voucherPackageExclusions';

    protected $fillable = [
        'voucherExclusionId',
        'voucherId',
        'isHighLight',
    ];

    public function voucherExclusion()
    {
        return $this->belongsTo(VoucherExclusion::class, 'voucherExclusionId', 'id');
    }
}
