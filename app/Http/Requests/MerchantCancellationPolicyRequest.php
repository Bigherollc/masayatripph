<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class MerchantCancellationPolicyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'merchantId' => 'required|integer|exists:merchants,id',
            'daysToCancel' => 'required|numeric',
            'cancellationFee' => 'required|numeric',
            'isRefundable' => 'required|digits:1',
            'refund' => 'required|numeric',
            'policy' => 'required|string',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            'success' => false,
            'message' => 'Error',
            'errors' => $errors,
         ]);   

         throw (new ValidationException($validator, $response));
    }
}
