<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class UserPermissionRequest extends FormRequest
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
            'userTypeId' => 'required|integer',
            'userCreate' => 'sometimes|boolean',
            'userRead' => 'sometimes|boolean',
            'userUpdate' => 'sometimes|boolean',
            'userDelete' => 'sometimes|boolean',
            'hotelCreate' => 'sometimes|boolean',
            'hotelRead' => 'sometimes|boolean',
            'hotelUpdate' => 'sometimes|boolean',
            'hotelDelete' => 'sometimes|boolean',
            'transactionCreate' => 'sometimes|boolean',
            'transactionRead' => 'sometimes|boolean',
            'transactionUpdate' => 'sometimes|boolean',
            'transactionDelete' => 'sometimes|boolean',
            'travelCreate' => 'sometimes|boolean',
            'travelRead' => 'sometimes|boolean',
            'travelUpdate' => 'sometimes|boolean',
            'travelDelete' => 'sometimes|boolean',
            'diningCreate' => 'sometimes|boolean',
            'diningRead' => 'sometimes|boolean',
            'diningUpdate' => 'sometimes|boolean',
            'diningDelete' => 'sometimes|boolean',
            'transportationCreate' => 'sometimes|boolean',
            'transportationRead' => 'sometimes|boolean',
            'transportationUpdate' => 'sometimes|boolean',
            'transportationDelete' => 'sometimes|boolean',
            'visaCreate' => 'sometimes|boolean',
            'visaRead' => 'sometimes|boolean',
            'visaUpdate' => 'sometimes|boolean',
            'visaDelete' => 'sometimes|boolean',
            'voucherCreate' => 'sometimes|boolean',
            'voucherRead' => 'sometimes|boolean',
            'voucherUpdate' => 'sometimes|boolean',
            'voucherDelete' => 'sometimes|boolean',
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
