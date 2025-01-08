<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherHighlight extends Model
{
    use HasFactory;

    protected $table = 'voucherHighlights';

    protected $fillable = [
        'voucherId',
        'highlights',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }
}
