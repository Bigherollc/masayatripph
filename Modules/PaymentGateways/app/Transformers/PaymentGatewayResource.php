<?php

namespace Modules\PaymentGateways\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentGatewayResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {   
        $credentials = json_decode($this->credentials);
        return [
            'label' => $this->label,
            'logo' => $this->logo,
            'gateway' => $this->gateway,
            'key' => $this->gateway == 'stripe' ?  $credentials->publishable_key : $credentials->alipay_public_key,
            'active' => $this->active,
        ];
    }
}
