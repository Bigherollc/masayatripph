<?php
namespace Modules\PaymentGateway\Services;

use \Modules\PaymentGateway\Repositories\PaymentGatewayRepository;


class PaymentGatewayService
{
    protected PaymentGatewayRepository $paymentGatewayRepository;

    public function __construct(PaymentGatewayRepository  $paymentGatewayRepository)
    {
        $this->paymentGatewayRepository = $paymentGatewayRepository;
    }

    public function gateway_activations(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->paymentGatewayRepository->gateway_activations();
    }

    public function gateway_active()
    {
        return $this->paymentGatewayRepository->gateway_active();
    }

    public function update_gateway_credentials($data): null
    {

        return $this->paymentGatewayRepository->update_gateway_credentials($data);
    }

    public function update_activation($data)
    {
        return $this->paymentGatewayRepository->update_activation($data);
    }

    public function update($data, $id)
    {
        //
    }

    public function findById($id)
    {
        return $this->paymentGatewayRepository->findById($id);
    }

    public function delete($id)
    {
        //
    }
}
