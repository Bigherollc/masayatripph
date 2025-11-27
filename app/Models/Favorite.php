<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotelId',
        'customerId',
        'voucherId',
        'status',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customerId', 'id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }
}
