<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherSale extends Model
{
    use HasFactory;

    protected $table = 'voucherSales';

    protected $fillable = [
        'invoiceId',
        'customerId',
        'userId',
        'voucherId',
        'quantity',
        'hotelId',
        'purchaseDate',
        'claimStatusId',
        'claimedAt'
    ];

    public function user() 
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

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

    public function invoice() 
    {
        return $this->belongsTo(Invoice::class, 'invoiceId', 'id');
    }
}
