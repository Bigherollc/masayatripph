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
        $this->activeGateways = $this->paymentGatewayService->gateway_activations()
            ->pluck('active_status', 'id')
            ->toArray();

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
        // Toggle the value
        $this->activeGateways[$id] = (bool)$this->activeGateways[$id];

        // Update the database
        $this->getPaymentGatewayService()->update_activation([
            'id' => $id,
            'status' => $this->activeGateways[$id],
        ]);

        $data["gateway_activations"] = $this->paymentGatewayService->gateway_activations();

        // Emit an event to notify the child component
        $this->dispatch('updatePaymentForms', $data["gateway_activations"]);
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
