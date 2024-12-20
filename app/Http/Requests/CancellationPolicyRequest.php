<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class CancellationPolicyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function true()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            // 'hotelId' => 'required|exists:hotels,id',
            'daysToCancel' => 'required|integer',
            'isWithCancellationFee' => 'required',
            'cancellationFee' => 'required|integer|max:100',
            'isRefundable' => 'required',
            'refund' => 'required|integer|max:100',
            // 'policy' => 'required'
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            'success' => false,
            'message' => 'Error',
            'errors' => $validator->messages(),
         ]);   

         throw (new ValidationException($validator, $response));
    }
}
