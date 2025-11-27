<?php

namespace Modules\PaymentGateways\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\PaymentGateways\Database\Factories\PaymentGatewayFactory;

class PaymentGateway extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'label',
        'logo',
        'gateway', 
        'credentials', 
        'active'];

    protected $casts = [
        'credentials' => 'array', 
    ];
}
