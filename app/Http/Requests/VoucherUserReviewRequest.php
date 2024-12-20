<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class VoucherUserReviewRequest extends FormRequest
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
            'voucherId' => 'required|integer|exists:vouchers,id',
            'userId' => 'required|integer|exists:users,id',
            'review' => 'required|string',
            'safetyMeasures' => 'required|digits:1',
            'facility' => 'required|digits:1',
            'valueForMoney' => 'required|digits:1',
            'service' => 'required|digits:1',
            'status' => 'digits:1',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            'success' => false,
            'message' => 'Validation Error',
            'errors' => $errors,
         ]);   
 
         throw (new ValidationException($validator, $response));
    }
}
