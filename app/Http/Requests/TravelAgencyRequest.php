<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class TravelAgencyRequest extends FormRequest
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
            'travelAgency' => 'required|string|unique:travelAgencies,travelAgency,'.$this->id,
            'contactPerson' => 'required|string',
            'contactNumber' => 'required|numeric',
            'email' => 'required|email|unique:travelAgencies,email,'.$this->id,
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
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
