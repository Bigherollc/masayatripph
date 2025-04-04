<?php

namespace Modules\PaymentGateway\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\PaymentGateway\Database\Factories\PaymentMethodCredentialsFactory;

class PaymentMethodCredentials extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'credentials'
    ];

    // protected static function newFactory(): PaymentMethodCredentialsFactory
    // {
    //     // return PaymentMethodCredentialsFactory::new();
    // }
}
