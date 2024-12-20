<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class VoucherRequest extends FormRequest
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
            'categoryId' => 'required|numeric',
            'voucherName' => 'required|string',
            'description' => 'required|string',
            'quantity' => 'required|integer',
            'city' => 'required|string',
            'country' => 'required|string',
            'validFrom' => 'required|date',
            'validUntil' => 'required|date',
            'noOfPax' => 'required|integer',
            'price' => 'required|numeric',
            'masayaPoints' => 'required|numeric',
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
