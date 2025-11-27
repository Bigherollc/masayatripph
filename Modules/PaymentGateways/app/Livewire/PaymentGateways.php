<?php

namespace Modules\PaymentGateways\Livewire;

use Livewire\Component;
use Modules\PaymentGateways\Models\PaymentGateway;

class PaymentGateways extends Component
{
    public $formData = [
        'stripe' => [
            'credentials' => [
                'secret_key' => '',
                'publishable_key' => '',
                'webhook_secret' => ''
            ],
            'active' => false,
        ],
        'alipay' => [
            'credentials' => [
                'app_id' => '',
                'merchant_private_key' => '',
                'alipay_public_key' => '',
            ],
            'active' => false,
        ],
    ];

    public function mount()
    {

        $stripe = PaymentGateway::where('gateway', 'stripe')->first();
        if ($stripe) {
            $this->formData['stripe']['credentials'] = json_decode($stripe->credentials, true);
            $this->formData['stripe']['active'] = $stripe->active;
        }

        $alipay = PaymentGateway::where('gateway', 'alipay')->first();
        if ($alipay) {
            $this->formData['alipay']['credentials'] = json_decode($alipay->credentials, true);
            $this->formData['alipay']['active'] = $alipay->active;
        }
    }

    // Submit the form
    public function submitForm()
    {

        PaymentGateway::updateOrCreate(
            ['gateway' => 'stripe'],
            [
                'credentials' => json_encode($this->formData['stripe']['credentials']),
                'active' => $this->formData['stripe']['active'],
            ]
        );

        PaymentGateway::updateOrCreate(
            ['gateway' => 'alipay'],
            [
                'credentials' => json_encode($this->formData['alipay']['credentials']),
                'active' => $this->formData['alipay']['active'],
            ]
        );

        session()->flash('success', 'Payment Gateway saved successfully!');
    }

    public function render()
    {
        return view('paymentgateways::livewire.form');
    }
}
