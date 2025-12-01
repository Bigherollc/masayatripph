<?php

namespace Modules\PaymentGateway\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['payment_method_logo'];

    protected function paymentMethodLogo(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->logo ? \Storage::disk('public')->url($this->logo) : null
        );
    }

    public function paymentMethodCredentials()
    {
        return $this->hasMany(PaymentMethodCredentials::class);
    }
}
