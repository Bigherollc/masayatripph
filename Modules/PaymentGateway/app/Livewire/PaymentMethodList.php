<?php

namespace Modules\PaymentGateway\Livewire;

use Livewire\Component;
use Modules\PaymentGateway\Services\PaymentGatewayService;

class PaymentMethodList extends Component
{

    public $data;
    public $pageType = 'withHeader';
    public $activeGateways = [];
    protected ?PaymentGatewayService $paymentGatewayService = null;
    public function mount(PaymentGatewayService $paymentGatewayService): void
    {
        $this->paymentGatewayService = $paymentGatewayService;
        foreach ($this->paymentGatewayService->gateway_activations() as $gateway) {
            $this->activeGateways[$gateway->id] = $gateway->active_status == 1;
        }

    }

    private function getPaymentGatewayService(): PaymentGatewayService
    {
        if (!$this->paymentGatewayService) {
            $this->paymentGatewayService = app(PaymentGatewayService::class);
        }

        return $this->paymentGatewayService;
    }

    public function activatePaymentMethod(int $id): void
    {

        $status = isset($this->activeGateways[$id]) ? $this->activeGateways[$id] : false;

        // Resolve service inside the method
        $this->getPaymentGatewayService()->update_activation([
            'id' => $id,
            'status' => $status,
        ]);
    $this->reset();
    }
    public function render()
    {

        $data["gateway_activations"] = $this->paymentGatewayService->gateway_activations();

        if(!isModuleActive('Bkash'))
        {
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'Bkash'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('SslCommerz')){
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'SslCommerz'){
                    return $item->id;
                }
            });
        }

        if(!isModuleActive('MercadoPago')){
            $data['gateway_activations'] =  $data['gateway_activations']->filter(function($item) {
                if($item->method != 'Mercado Pago'){
                    return $item->id;
                }
            });
        }
        return view('paymentgateway::livewire.payment-method-list', [
            "gateway_activations" => $data["gateway_activations"],
            "pageType" => $this->pageType
        ]);
    }
}
