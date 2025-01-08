<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancellationPolicy extends Model
{
    use HasFactory;

    protected $table = 'cancellationPolicies';

    protected $fillable = [
        'hotelId',
        'daysToCancel',
        'isWithCancellationFee',
        'cancellationFee',
        'isRefundable',
        'refund',
        'policy',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
}
