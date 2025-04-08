<?php

namespace Modules\PaymentGateway\Repositories;

use Illuminate\Support\Arr;
use Modules\PaymentGateway\Models\PaymentMethod;

class PaymentGatewayRepository
{
    public function gateway_activations()
    {
        return PaymentMethod::with('paymentMethodCredentials')->get();
    }

    public function gateway_active()
    {
        return PaymentMethod::where('active_status', 1)->get();
    }

    public function update_gateway_credentials(array $data)
    {
        $gateway = PaymentMethod::find($data['id']);

        if (!empty($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
            // Define upload path
            $uploadPath = 'payment_gateway';

            // Generate a unique filename
            $fileName = time() . '_' . $data['logo']->getClientOriginalName();

            // Store file in public/payment_gateway
            $data['logo']->move(public_path($uploadPath), $fileName);

            // Save relative path in database
            $data['logo_src'] = "$uploadPath/$fileName";

            // Optionally delete old logo file if it exists
            if (!empty($gateway->logo) && file_exists(public_path($gateway->logo))) {
                unlink(public_path($gateway->logo));
            }
        }

        if (!empty($data['logo_src'])) {
            $gateway->logo = $data['logo_src'];
        }

        $gateway->save();

        foreach ($data['types'] as $key => $type) {
            $this->overWriteEnvFile($type, $data[$type]);
        }
    }

    public function update_activation(array $data)
    {
        return PaymentMethod::where('id',$data['id'])->update([
            'active_status' => $data['status'],
        ]);
    }

    public function overWriteEnvFile($type, $val)
    {
        $path = base_path('.env');
        if (file_exists($path)) {
            $val = '"'.trim($val).'"';
            if(is_numeric(strpos(file_get_contents($path), $type)) && strpos(file_get_contents($path), $type) >= 0){
                file_put_contents($path, str_replace(
                    $type.'="'.env($type).'"', $type.'='.$val, file_get_contents($path)
                ));
            }
            else{
                file_put_contents($path, file_get_contents($path)."\r\n".$type.'='.$val);
            }
        }
    }

    public function findById($id)
    {
        return PaymentMethod::where('id', $id)->where('active_status', 1)->first();
    }

    public function update(array $data, $id)
    {
        //
    }

    public function delete($id)
    {
        //
    }
}
