<?php

namespace Modules\PaymentGateway\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\PaymentGateway\Database\Factories\CreatePaymentMethodCredentialsTableFactory;

class PaymentMethodCredentials extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): CreatePaymentMethodCredentialsTableFactory
    // {
    //     // return CreatePaymentMethodCredentialsTableFactory::new();
    // }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
