<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class TransportationRequest extends FormRequest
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
            'transportationCategoryId' => 'required|integer|exists:transportationCategories,id',
            // 'voucherId' =>'required|integer|exists:vouchers,id' ,
            'merchantId' => 'required|integer|exists:merchants,id',
            'startingPoint' => 'required|string',
            'endPoint' => 'required|string'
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
