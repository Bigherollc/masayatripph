<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Dining\Database\Factories\VoucherFactory;

class Voucher extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'restaurant_id',
        'code',
        'discount',
        'valid_from',
        'valid_to',
    ];

    // protected static function newFactory(): VoucherFactory
    // {
    //     // return VoucherFactory::new();
    // }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
