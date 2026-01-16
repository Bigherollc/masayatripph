<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHotelDetail extends Model
{
    use HasFactory;

    protected $table = 'transactionHotelDetails';

    protected $fillable = [
        'hotelId',
        'transactionDealsId',
        'roomId',
        'adults',
        'children',
        'count',
        'checkIn',
        'checkOut',
        'hotelConfirmationNo',
    ];

    public function transactionDeal()
    {
        return $this->belongsTo(TransactionDeal::class, 'transactionDealsId', 'id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'roomId', 'id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
}
