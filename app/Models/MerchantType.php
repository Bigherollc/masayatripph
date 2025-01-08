<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantType extends Model
{
    use HasFactory;

    protected $table = 'merchantTypes';

    protected $fillable = [
        'merchantType',
        'isForTours',
        'isForDining',
        'isForTransportation',
        'isForVisa',
    ];

    public function merchant()
    {
        return $this->hasMany(Merchant::class, 'merchantTypeId', 'id');
    }
}
