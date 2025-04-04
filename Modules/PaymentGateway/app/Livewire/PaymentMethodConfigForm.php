<?php

namespace Modules\PaymentGateway\Livewire;

use Livewire\Component;

class PaymentMethodConfigForm extends Component
{
    public $activeGateways;

    protected $listeners = ['updatePaymentForms' => 'loadActiveGateways'];

    public function mount($activeGateways): void
    {
       $this->activeGateways = $activeGateways;
    }

    public function render()
    {
        return view('paymentgateway::livewire.payment-method-config-form', [
            'gateway_activations' => $this->activeGateways,
        ]);
    }
}
