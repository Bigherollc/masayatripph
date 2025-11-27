<?php

namespace Modules\Checkout\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Checkout\Database\Factories\PaymentIntentFactory;

class PaymentIntent extends Model
{
    use HasFactory;

    protected $fillable = [
        'stripe_payment_intent_id',
        'amount',
        'currency',
        'status',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
