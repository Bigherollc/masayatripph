<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    use HasFactory;

    protected $table = 'userPermissions';

    protected $fillable = [
        'userTypeId',
        'userCreate',
        'userRead',
        'userUpdate',
        'userDelete',
        'hotelCreate',
        'hotelRead',
        'hotelUpdate',
        'hotelDelete',
        'transactionCreate',
        'transactionRead',
        'transactionUpdate',
        'transactionDelete',
        'travelCreate',
        'travelRead',
        'travelUpdate',
        'travelDelete',
        'diningCreate',
        'diningRead',
        'diningUpdate',
        'diningDelete',
        'transportationCreate',
        'transportationRead',
        'transportationUpdate',
        'transportationDelete',
        'visaCreate',
        'visaRead',
        'visaUpdate',
        'visaDelete',
        'voucherCreate',
        'voucherRead',
        'voucherUpdate',
        'voucherDelete',
    ];

    public function userType()
    {
        return $this->belongsTo(UserType::class, 'userTypeId', 'id');
    }

}
