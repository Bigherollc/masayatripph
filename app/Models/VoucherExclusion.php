<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherExclusion extends Model
{
    use HasFactory;

    protected $table = 'voucherExclusions';

    protected $fillable = [
        'voucherCategoryId',
        'exclusion',
        'icon',
    ];

    public function voucherCategory()
    {
        return $this->belongsTo(VoucherCategory::class, 'voucherCategoryId', 'id');
    }
}
