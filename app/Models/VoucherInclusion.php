<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherInclusion extends Model
{
    use HasFactory;

    protected $table = 'voucherInclusions';

    protected $fillable = [
        'voucherCategoryId',
        'icon',
        'inclusion',
    ];

    public function voucherCategory()
    {
        return $this->belongsTo(VoucherCategory::class, 'voucherCategoryId', 'id');
    }
}
