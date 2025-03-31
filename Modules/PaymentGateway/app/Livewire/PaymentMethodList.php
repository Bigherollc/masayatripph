<?php

namespace Modules\PaymentGateway\Livewire;

use Livewire\Component;
use Modules\PaymentGateway\Services\PaymentGatewayService;

class PaymentMethodList extends Component
{

    public $data;
    public $pageType = 'withHeader';

    public function mount(PaymentGatewayService $paymentGatewayService): void
    {
        $this->data["gateway_activations"] = $paymentGatewayService->gateway_activations();

        if(!isModuleActive('Bkash'))
        {
            $this->data['gateway_activations'] =  $this->data['gateway_activations']->filter(function($item) {
                if($item->method != 'Bkash'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('SslCommerz')){
            $this->data['gateway_activations'] =  $this->data['gateway_activations']->filter(function($item) {
                if($item->method != 'SslCommerz'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('MercadoPago')){
            $this->data['gateway_activations'] =  $this->data['gateway_activations']->filter(function($item) {
                if($item->method != 'Mercado Pago'){
                    return $item->id;
                }
            });
        }

    }
    public function render()
    {
        return view('paymentgateway::livewire.payment-method-list', [
            "gateway_activations" => $this->data["gateway_activations"],
            "pageType" => $this->pageType
        ]);
    }
}
